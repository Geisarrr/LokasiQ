<?php

namespace App\Services\Admin;

use App\Enums\AreaStatus;
use App\Enums\CoffeeConcept;
use App\Enums\OrderAreaStatus;
use App\Enums\OrderStatus;
use App\Models\Area;
use App\Models\AuditEvent;
use App\Models\Order;
use App\Models\OrderArea;
use App\Models\User;
use App\Notifications\OrderMilestoneNotification;
use App\Services\Shared\MlServiceClient;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderAreaRecommendationService
{
    public function __construct(
        private readonly MlServiceClient $mlClient,
    ) {}

    /**
     * Generate internal draft area candidates for admin review (invisible to customer per FR-04).
     *
     * @param  array<int, int>|null  $areaIds
     * @return Collection<int, OrderArea>
     */
    public function generateDraftCandidates(User $admin, Order $order, ?array $areaIds = null): Collection
    {
        $this->ensureAdmin($admin);

        return DB::transaction(function () use ($admin, $order, $areaIds): Collection {
            $lockedOrder = Order::query()
                ->with('currentBriefVersion')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($lockedOrder->status, [OrderStatus::PreparingAreas, OrderStatus::AwaitingAreaChoice], true)) {
                throw ValidationException::withMessages([
                    'order' => 'Kandidat area hanya dapat disusun setelah pembayaran terverifikasi.',
                ]);
            }

            $briefCities = $lockedOrder->currentBriefVersion?->requirements['cities'] ?? [];

            $areasQuery = Area::query()
                ->with('latestVersion')
                ->where('status', AreaStatus::Active->value);

            if ($areaIds !== null && $areaIds !== []) {
                $areasQuery->whereIn('id', $areaIds);
            } elseif ($briefCities !== []) {
                $areasQuery->whereIn('city', $briefCities);
            }

            $areas = $areasQuery->orderBy('id')->get();

            if ($areas->isEmpty()) {
                throw ValidationException::withMessages([
                    'areas' => 'Tidak ada area aktif yang cocok dengan cakupan wilayah brief.',
                ]);
            }

            $round = max(1, (int) $lockedOrder->orderAreas()->max('recommendation_round'));
            $hasSentOrSelectedInRound = $lockedOrder->orderAreas()
                ->where('recommendation_round', $round)
                ->whereIn('status', [OrderAreaStatus::Sent->value, OrderAreaStatus::Selected->value])
                ->exists();

            if ($hasSentOrSelectedInRound) {
                $lockedOrder->orderAreas()
                    ->where('recommendation_round', $round)
                    ->whereIn('status', [OrderAreaStatus::Draft->value, OrderAreaStatus::Sent->value])
                    ->update(['status' => OrderAreaStatus::Superseded]);

                $round++;
            }

            $created = new Collection;

            foreach ($areas as $area) {
                $latestVersion = $area->latestVersion;

                if ($latestVersion === null) {
                    continue;
                }

                $orderArea = OrderArea::query()->firstOrCreate(
                    [
                        'order_id' => $lockedOrder->id,
                        'recommendation_round' => $round,
                        'area_version_id' => $latestVersion->id,
                    ],
                    [
                        'status' => OrderAreaStatus::Draft,
                        'recommendation_snapshot' => [
                            'area_name' => $latestVersion->name,
                            'city' => $latestVersion->city,
                            'curation_rationale' => $latestVersion->curation_rationale,
                            'data_source_name' => $latestVersion->data_source_name,
                            'limitations_note' => $latestVersion->limitations_note,
                            'context_snapshot' => $latestVersion->context_snapshot,
                        ],
                    ],
                );

                $created->push($orderArea);
            }

            AuditEvent::record(
                eventType: 'order_areas.drafts_generated',
                actor: $admin,
                subject: $lockedOrder,
                orderId: $lockedOrder->id,
                payload: [
                    'round' => $round,
                    'count' => $created->count(),
                ],
            );

            return $created->load('areaVersion.area');
        });
    }

    /**
     * Generate ML-ranked internal draft candidates for Admin review (FR-04).
     * Never publishes directly to the customer; Admin still reviews and sends via sendRecommendations().
     *
     * @param  array<int, int>|null  $areaIds
     * @return array{
     *     model_version: string,
     *     status_skor: string,
     *     atribusi: string,
     *     disclaimer: string,
     *     order_areas: Collection<int, OrderArea>,
     * }
     */
    public function generateMlDraftCandidates(
        User $admin,
        Order $order,
        ?array $areaIds = null,
        ?int $topK = null,
    ): array {
        $this->ensureAdmin($admin);

        $order->loadMissing('currentBriefVersion');

        if (! in_array($order->status, [OrderStatus::PreparingAreas, OrderStatus::AwaitingAreaChoice], true)) {
            throw ValidationException::withMessages([
                'order' => 'Kandidat area hanya dapat disusun setelah pembayaran terverifikasi.',
            ]);
        }

        $requirements = $order->currentBriefVersion?->requirements ?? [];
        $briefCities = is_array($requirements['cities'] ?? null) ? array_values($requirements['cities']) : [];

        $areasQuery = Area::query()
            ->with('latestVersion')
            ->where('status', AreaStatus::Active->value);

        if ($areaIds !== null && $areaIds !== []) {
            $areasQuery->whereIn('id', $areaIds);
        } elseif ($briefCities !== []) {
            $areasQuery->whereIn('city', $briefCities);
        }

        $areas = $areasQuery->orderBy('id')->get();

        if ($areas->isEmpty()) {
            throw ValidationException::withMessages([
                'areas' => 'Tidak ada area aktif yang cocok dengan cakupan wilayah brief.',
            ]);
        }

        $concept = $order->currentBriefVersion?->concept?->value ?? CoffeeConcept::Takeaway->value;
        $briefPayload = [
            'concept' => $concept,
            'annual_rent_budget_idr' => max(1_000_000, (int) ($requirements['annual_rent_budget_idr'] ?? 140_000_000)),
            'min_size_sqm' => isset($requirements['min_size_sqm']) ? (float) $requirements['min_size_sqm'] : 30.0,
            'target_customers' => (string) ($requirements['target_customers'] ?? ''),
            'cities' => $briefCities,
        ];

        $candidatesByCode = [];
        $candidatePayloads = [];

        foreach ($areas as $area) {
            $latestVersion = $area->latestVersion;

            if ($latestVersion === null) {
                continue;
            }

            $context = is_array($latestVersion->context_snapshot) ? $latestVersion->context_snapshot : [];

            $candidatePayload = [
                'area_id' => $area->id,
                'area_version_id' => $latestVersion->id,
                'area_code' => $area->code,
                'name' => $latestVersion->name,
                'city' => $latestVersion->city,
                'lat' => $latestVersion->centroid_lat,
                'lng' => $latestVersion->centroid_lng,
            ];

            foreach ([
                'similar_business_count',
                'place_comfort_score',
                'population_density_per_km2',
                'traffic_congestion_index',
                'transit_access_score',
                'office_campus_count',
                'parking_score',
                'avg_annual_rent_idr',
                'dominant_segment',
            ] as $optionalKey) {
                if (array_key_exists($optionalKey, $context) && $context[$optionalKey] !== null) {
                    $candidatePayload[$optionalKey] = $context[$optionalKey];
                }
            }

            $candidatesByCode[$area->code] = $area;
            $candidatePayloads[] = $candidatePayload;
        }

        if ($candidatePayloads === []) {
            throw ValidationException::withMessages([
                'areas' => 'Area aktif yang cocok belum memiliki versi kurasi.',
            ]);
        }

        // Perform network I/O outside database transaction / row locks.
        $mlResponse = $this->mlClient->recommendAreas(
            brief: $briefPayload,
            candidates: $candidatePayloads,
            topK: $topK,
        );

        $recommendations = is_array($mlResponse['recommendations'] ?? null)
            ? $mlResponse['recommendations']
            : [];

        $modelVersion = (string) ($mlResponse['model_version'] ?? 'unknown');
        $statusSkor = (string) ($mlResponse['status_skor'] ?? 'indikatif, bukan laporan resmi');
        $atribusi = (string) ($mlResponse['atribusi'] ?? 'Layanan ini menggunakan API Badan Pusat Statistik (BPS).');
        $disclaimer = (string) ($mlResponse['disclaimer'] ?? 'Skor ML bersifat indikatif untuk ditinjau Admin.');

        $created = DB::transaction(function () use (
            $admin,
            $order,
            $recommendations,
            $candidatesByCode,
            $modelVersion,
            $statusSkor,
            $atribusi,
            $disclaimer,
        ): Collection {
            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($lockedOrder->status, [OrderStatus::PreparingAreas, OrderStatus::AwaitingAreaChoice], true)) {
                throw ValidationException::withMessages([
                    'order' => 'Kandidat area hanya dapat disusun setelah pembayaran terverifikasi.',
                ]);
            }

            $round = max(1, (int) $lockedOrder->orderAreas()->max('recommendation_round'));
            $hasSentOrSelectedInRound = $lockedOrder->orderAreas()
                ->where('recommendation_round', $round)
                ->whereIn('status', [OrderAreaStatus::Sent->value, OrderAreaStatus::Selected->value])
                ->exists();

            if ($hasSentOrSelectedInRound) {
                $lockedOrder->orderAreas()
                    ->where('recommendation_round', $round)
                    ->whereIn('status', [OrderAreaStatus::Draft->value, OrderAreaStatus::Sent->value])
                    ->update(['status' => OrderAreaStatus::Superseded]);

                $round++;
            }

            $saved = new Collection;

            foreach ($recommendations as $rec) {
                $code = (string) ($rec['area_code'] ?? '');
                $area = $candidatesByCode[$code] ?? null;
                $latestVersion = $area?->latestVersion;

                if ($area === null || $latestVersion === null) {
                    continue;
                }

                $snapshot = [
                    'area_name' => $latestVersion->name,
                    'city' => $latestVersion->city,
                    'curation_rationale' => $latestVersion->curation_rationale,
                    'data_source_name' => $latestVersion->data_source_name,
                    'limitations_note' => $latestVersion->limitations_note,
                    'context_snapshot' => $latestVersion->context_snapshot,
                    'ml_recommendation' => [
                        'model_version' => $modelVersion,
                        'status_skor' => $statusSkor,
                        'rank' => (int) ($rec['rank'] ?? 0),
                        'ml_score' => (float) ($rec['ml_score'] ?? 0.0),
                        'tier_kelayakan' => (string) ($rec['tier_kelayakan'] ?? ''),
                        'klaster_peringkat' => $rec['klaster_peringkat'] ?? null,
                        'confidence' => (string) ($rec['confidence'] ?? 'low'),
                        'missing_features' => $rec['missing_features'] ?? [],
                        'top_positive_factors' => $rec['top_positive_factors'] ?? [],
                        'top_risk_factors' => $rec['top_risk_factors'] ?? [],
                        'limitations_note' => (string) ($rec['limitations_note'] ?? $disclaimer),
                        'atribusi' => $atribusi,
                    ],
                ];

                $orderArea = OrderArea::query()->updateOrCreate(
                    [
                        'order_id' => $lockedOrder->id,
                        'recommendation_round' => $round,
                        'area_version_id' => $latestVersion->id,
                    ],
                    [
                        'status' => OrderAreaStatus::Draft,
                        'recommendation_snapshot' => $snapshot,
                    ],
                );

                $saved->push($orderArea);
            }

            AuditEvent::record(
                eventType: 'order_areas.ml_drafts_generated',
                actor: $admin,
                subject: $lockedOrder,
                orderId: $lockedOrder->id,
                payload: [
                    'round' => $round,
                    'count' => $saved->count(),
                    'model_version' => $modelVersion,
                ],
            );

            return $saved->load('areaVersion.area');
        });

        return [
            'model_version' => $modelVersion,
            'status_skor' => $statusSkor,
            'atribusi' => $atribusi,
            'disclaimer' => $disclaimer,
            'order_areas' => $created,
        ];
    }

    /**
     * Review and publish selected draft recommendations to the customer (FR-04).
     *
     * @param  array<int, int>  $orderAreaIds
     * @param  array<int, array<string, mixed>>  $snapshotOverrides
     * @return Collection<int, OrderArea>
     */
    public function sendRecommendations(
        User $admin,
        Order $order,
        array $orderAreaIds,
        array $snapshotOverrides = [],
    ): Collection {
        $this->ensureAdmin($admin);

        $uniqueIds = array_values(array_unique(array_map('intval', $orderAreaIds)));

        if ($uniqueIds === []) {
            throw ValidationException::withMessages([
                'order_area_ids' => 'Pilih minimal satu kandidat area untuk dikirim ke pelanggan.',
            ]);
        }

        return DB::transaction(function () use ($admin, $order, $uniqueIds, $snapshotOverrides): Collection {
            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($lockedOrder->status, [OrderStatus::PreparingAreas, OrderStatus::AwaitingAreaChoice], true)) {
                throw ValidationException::withMessages([
                    'order' => 'Status pesanan tidak mengizinkan pengiriman rekomendasi area.',
                ]);
            }

            // Enforce same-order ownership (AC-39).
            $candidates = OrderArea::query()
                ->where('order_id', $lockedOrder->id)
                ->whereIn('id', $uniqueIds)
                ->lockForUpdate()
                ->get();

            if ($candidates->count() !== count($uniqueIds)) {
                throw ValidationException::withMessages([
                    'order_area_ids' => 'Terdapat kandidat area yang tidak berasal dari pesanan ini.',
                ]);
            }

            $sentAt = now();

            foreach ($candidates as $candidate) {
                if ($candidate->status !== OrderAreaStatus::Draft) {
                    throw ValidationException::withMessages([
                        'order_area_ids' => 'Hanya kandidat berstatus draf yang dapat dikirim ke pelanggan.',
                    ]);
                }

                $override = $snapshotOverrides[$candidate->id] ?? [];
                $snapshot = array_merge($candidate->recommendation_snapshot ?? [], $override);

                $candidate->update([
                    'status' => OrderAreaStatus::Sent,
                    'recommendation_snapshot' => $snapshot,
                    'reviewed_by' => $admin->id,
                    'sent_at' => $sentAt,
                ]);
            }

            if ($lockedOrder->status === OrderStatus::PreparingAreas) {
                $lockedOrder->update([
                    'status' => OrderStatus::AwaitingAreaChoice,
                ]);
            }

            AuditEvent::record(
                eventType: 'order_areas.sent',
                actor: $admin,
                subject: $lockedOrder,
                orderId: $lockedOrder->id,
                payload: [
                    'order_area_ids' => $uniqueIds,
                    'sent_at' => $sentAt->toIso8601String(),
                ],
            );

            DB::afterCommit(static function () use ($lockedOrder): void {
                $freshOrder = $lockedOrder->fresh(['customer']);
                if ($freshOrder?->customer !== null) {
                    $freshOrder->customer->notify(new OrderMilestoneNotification($freshOrder, 'areas_sent'));
                }
            });

            return $candidates->fresh()->load('areaVersion.area');
        });
    }

    private function ensureAdmin(User $admin): void
    {
        if (! $admin->isAdmin()) {
            throw ValidationException::withMessages([
                'role' => 'Hanya admin yang dapat meninjau atau mengirim rekomendasi area.',
            ]);
        }
    }
}
