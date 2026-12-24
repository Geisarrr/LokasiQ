<?php

namespace App\Support;

use App\Enums\AreaStatus;
use App\Enums\OrderStatus;
use App\Enums\PartnerAssignmentStatus;
use App\Enums\PartnerOfferStatus;
use App\Models\Area;
use App\Models\ConsultationAppointment;
use App\Models\Order;
use App\Models\OrderProperty;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class WorkspaceDataProvider
{
    /**
     * Load real database orders scoped strictly to the authenticated user's role.
     *
     * @return array<int, array<string, mixed>>
     */
    public function ordersForUser(?User $user, string $role): array
    {
        if ($user === null) {
            return [];
        }

        $query = Order::query()
            ->with([
                'brief',
                'currentBriefVersion',
                'selectedOrderAreas.areaVersion',
                'partnerAssignments.partner',
                'reports',
            ])
            ->orderByDesc('id');

        if ($role === 'customer') {
            $query->where('customer_id', $user->id);
        } elseif ($role === 'partner') {
            $query->where(function (Builder $builder) use ($user): void {
                $builder
                    ->whereHas('partnerAssignments', fn (Builder $q): Builder => $q->where('partner_id', $user->id))
                    ->orWhereHas('partnerOffers', fn (Builder $q): Builder => $q
                        ->where('partner_id', $user->id)
                        ->where('status', PartnerOfferStatus::Offered->value));
            });
        }

        $result = [];

        foreach ($query->get() as $order) {
            $result[$order->id] = $this->formatOrder($order);
        }

        return $result;
    }

    /**
     * Format a real Eloquent Order into the view payload contract used across Blade views.
     *
     * @return array<string, mixed>
     */
    public function formatOrder(Order $order): array
    {
        $order->loadMissing([
            'brief',
            'currentBriefVersion',
            'selectedOrderAreas.areaVersion',
            'partnerAssignments.partner',
        ]);

        $briefVersion = $order->currentBriefVersion;
        $requirements = $briefVersion?->requirements ?? [];
        $cities = $requirements['cities'] ?? [];
        $selectedNames = $order->selectedOrderAreas
            ->map(fn ($oa): ?string => $oa->areaVersion?->name)
            ->filter()
            ->values()
            ->all();

        $activeAssignment = $order->partnerAssignments
            ->first(fn ($a): bool => $a->status === PartnerAssignmentStatus::Active);

        [$tone, $stage] = match ($order->status) {
            OrderStatus::Draft, OrderStatus::AwaitingPayment => ['neutral', 0],
            OrderStatus::PreparingAreas => ['info', 1],
            OrderStatus::AwaitingAreaChoice => ['warning', 2],
            OrderStatus::SearchingProperties, OrderStatus::InPartnerReview => ['info', 3],
            OrderStatus::ReportPublished, OrderStatus::Completed => ['success', 4],
            OrderStatus::Cancelled => ['danger', 0],
            default => ['neutral', 0],
        };

        $tz = (string) config('lokasiq.timezone', 'Asia/Jakarta');

        return [
            'id' => $order->id,
            'public_number' => $order->public_number,
            'name' => $order->brief?->title ?: $order->public_number,
            'concept' => $briefVersion?->concept?->label() ?? 'Takeaway',
            'concept_value' => $briefVersion?->concept?->value ?? 'takeaway',
            'city' => is_array($cities) && $cities !== [] ? implode(', ', $cities) : 'Jabodetabek',
            'area' => $selectedNames !== [] ? implode(' & ', $selectedNames) : 'Belum dipilih',
            'status' => $order->status?->label() ?? 'Menunggu Pembayaran',
            'status_value' => $order->status?->value ?? 'draft',
            'tone' => $tone,
            'stage' => $stage,
            'payment' => $order->paid_at !== null ? 'Terverifikasi' : 'Belum dibayar',
            'deadline' => $order->current_report_due_at !== null
                ? $order->current_report_due_at->copy()->timezone($tz)->format('d M Y, H.i').' WIB'
                : 'Belum dimulai',
            'budget' => (int) ($requirements['annual_rent_budget_idr'] ?? 0),
            'size' => (int) ($requirements['min_size_sqm'] ?? 0),
            'partner' => $activeAssignment?->partner?->name ?? 'Belum ditugaskan',
            'total_price_idr' => $order->total_price_idr,
            'is_real_db' => true,
        ];
    }

    /**
     * Load real properties for an order — preferring immutable published report snapshot (AC-38).
     *
     * @return array<int, array<string, mixed>>
     */
    public function propertiesForOrder(Order $order, int $version = 1): array
    {
        $report = Report::query()
            ->where('order_id', $order->id)
            ->where('version', $version)
            ->first();

        if ($report !== null && is_array($report->snapshot['properties'] ?? null)) {
            $items = [];

            foreach ($report->snapshot['properties'] as $index => $row) {
                $prop = $row['property'] ?? [];
                $ver = $row['verification'] ?? [];
                $indicators = is_array($row['indicators'] ?? null) ? $row['indicators'] : [];
                $values = [];

                foreach ($indicators as $ind) {
                    if (isset($ind['score']) && is_numeric($ind['score'])) {
                        $values[] = (int) round((float) $ind['score']);
                    }
                }

                $items[] = [
                    'id' => (string) ($prop['code'] ?? 'U-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)),
                    'name' => (string) ($prop['name'] ?? 'Kandidat Properti'),
                    'area' => (string) ($prop['city'] ?? 'Jabodetabek'),
                    'rent' => (int) ($ver['annual_rent_idr'] ?? 0),
                    'size' => (int) round((float) ($ver['area_sqm'] ?? 0)),
                    'power' => (string) ($ver['mandatory_checks']['power_va'] ?? 'Terkonfirmasi'),
                    'status' => 'Tersedia terkonfirmasi',
                    'score' => number_format((float) ($row['total_score'] ?? 0), 1, ',', '.'),
                    'values' => $values !== [] ? array_slice($values, 0, 4) : [80, 80, 80, 80],
                    'source' => 'Snapshot Laporan v'.$version.' · '.($ver['verified_at'] ?? ''),
                ];
            }

            return $items;
        }

        $orderProperties = OrderProperty::query()
            ->with(['property', 'latestVerification'])
            ->where('order_id', $order->id)
            ->get();

        if ($orderProperties->isEmpty()) {
            return [];
        }

        $items = [];

        foreach ($orderProperties as $index => $op) {
            $ver = $op->latestVerification;
            $items[] = [
                'id' => 'OP-'.$op->id,
                'name' => (string) ($op->property?->name ?? 'Unit #'.($index + 1)),
                'area' => (string) ($op->property?->city ?? 'Jabodetabek'),
                'rent' => (int) ($ver?->annual_rent_idr ?? 0),
                'size' => (int) round((float) ($ver?->area_sqm ?? 0)),
                'power' => (string) ($ver?->mandatory_checks['power_va'] ?? 'Belum terkonfirmasi'),
                'status' => $ver?->status?->label() ?? 'Ditemukan',
                'score' => '-',
                'values' => [0, 0, 0, 0],
                'source' => $ver !== null
                    ? 'Verifikasi · '.$ver->verified_at->timezone(config('lokasiq.timezone', 'Asia/Jakarta'))->format('d M Y, H.i').' WIB'
                    : 'Belum diverifikasi',
            ];
        }

        return $items;
    }

    /**
     * Load real curated areas from database (never leaking internal draft recommendations to customers per FR-04).
     *
     * @return array<int, array<string, mixed>>
     */
    public function areasForContext(?Order $order, string $role): array
    {
        if ($order !== null && $role === 'customer') {
            $visible = $order->orderAreas()
                ->visibleToCustomer()
                ->with('areaVersion.area')
                ->get();

            if ($visible->isNotEmpty()) {
                return $visible->map(static function ($oa): array {
                    $ver = $oa->areaVersion;
                    $snap = is_array($oa->recommendation_snapshot) ? $oa->recommendation_snapshot : [];
                    $ml = is_array($snap['ml_recommendation'] ?? null) ? $snap['ml_recommendation'] : null;

                    return [
                        'id' => (string) ($ver?->area?->code ?? $oa->id),
                        'order_area_id' => $oa->id,
                        'name' => (string) ($ver?->name ?? $snap['area_name'] ?? 'Kawasan'),
                        'city' => (string) ($ver?->city ?? $snap['city'] ?? 'Jabodetabek'),
                        'description' => (string) ($ver?->curation_rationale ?? $snap['curation_rationale'] ?? 'Kawasan terkurasi LokasiQ.'),
                        'context' => $ml !== null
                            ? "Skor ML indikatif {$ml['ml_score']} · {$ml['tier_kelayakan']}"
                            : (string) ($ver?->data_source_name ?? 'Kurasi LokasiQ'),
                        'source' => (string) ($ver?->data_source_name ?? 'Kurasi LokasiQ'),
                        'lat' => (float) ($ver?->centroid_lat ?? -6.2442),
                        'lon' => (float) ($ver?->centroid_lng ?? 106.7995),
                    ];
                })->all();
            }
        }

        if (! Schema::hasTable('areas')) {
            return [];
        }

        $areas = Area::query()
            ->with('latestVersion')
            ->where('status', AreaStatus::Active->value)
            ->orderBy('id')
            ->get();

        if ($areas->isEmpty()) {
            return [];
        }

        return $areas->map(static function (Area $area): array {
            $ver = $area->latestVersion;

            return [
                'id' => $area->code,
                'name' => $ver?->name ?? $area->name,
                'city' => $ver?->city ?? $area->city,
                'description' => (string) ($ver?->curation_rationale ?? 'Kawasan komersial Jabodetabek terkurasi LokasiQ.'),
                'context' => (string) ($ver?->limitations_note ?? 'Data spasial terkurasi'),
                'source' => (string) ($ver?->data_source_name ?? 'Kurasi LokasiQ'),
                'lat' => (float) ($ver?->centroid_lat ?? -6.2442),
                'lon' => (float) ($ver?->centroid_lng ?? 106.7995),
            ];
        })->all();
    }

    /**
     * Load real consultation sessions scoped by role.
     *
     * @return array<int, array<string, mixed>>
     */
    public function sessionsForUser(?User $user, string $role): array
    {
        if ($user === null) {
            return [];
        }

        $query = ConsultationAppointment::query()
            ->with(['consultation.order.brief', 'assignment.partner'])
            ->orderByDesc('starts_at');

        if ($role === 'customer') {
            $query->whereHas('consultation.order', fn (Builder $q): Builder => $q->where('customer_id', $user->id));
        } elseif ($role === 'partner') {
            $query->whereHas('assignment', fn (Builder $q): Builder => $q->where('partner_id', $user->id));
        }

        $tz = (string) config('lokasiq.timezone', 'Asia/Jakarta');

        return $query->get()->map(static function (ConsultationAppointment $appt) use ($tz): array {
            $order = $appt->consultation?->order;
            $start = $appt->starts_at->copy()->timezone($tz);
            $end = $appt->ends_at->copy()->timezone($tz);

            return [
                'order' => $order?->id ?? 0,
                'name' => $order?->brief?->title ?? $order?->public_number ?? 'Konsultasi',
                'date' => $start->format('d M Y'),
                'time' => $start->format('H.i').'–'.$end->format('H.i').' WIB',
                'status' => $appt->status?->label() ?? 'Diusulkan',
                'tone' => $appt->status?->value === 'confirmed' ? 'success' : 'warning',
                'partner' => $appt->assignment?->partner?->name ?? 'Mitra LokasiQ',
                'meeting_url' => $appt->meeting_url,
            ];
        })->all();
    }
}
