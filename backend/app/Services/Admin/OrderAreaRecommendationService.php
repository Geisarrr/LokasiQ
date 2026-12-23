<?php

namespace App\Services\Admin;

use App\Enums\AreaStatus;
use App\Enums\OrderAreaStatus;
use App\Enums\OrderStatus;
use App\Models\Area;
use App\Models\AuditEvent;
use App\Models\Order;
use App\Models\OrderArea;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderAreaRecommendationService
{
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
