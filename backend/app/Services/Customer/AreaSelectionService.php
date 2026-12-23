<?php

namespace App\Services\Customer;

use App\Enums\OrderAreaStatus;
use App\Enums\OrderStatus;
use App\Models\AuditEvent;
use App\Models\Order;
use App\Models\OrderArea;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AreaSelectionService
{
    /**
     * Save the customer's explicit area choices (max 3 areas, cross-city allowed per FR-05 & AC-01).
     *
     * @param  array<int, int>  $orderAreaIds
     * @return Collection<int, OrderArea>
     */
    public function selectAreas(User $customer, Order $order, array $orderAreaIds): Collection
    {
        if (! $customer->isCustomer() || $order->customer_id !== $customer->id) {
            throw ValidationException::withMessages([
                'order' => 'Anda tidak memiliki akses untuk memilih area pada pesanan ini.',
            ]);
        }

        $uniqueIds = array_values(array_unique(array_map('intval', $orderAreaIds)));
        $maxAreas = (int) config('lokasiq.max_selected_areas', 3);

        if ($uniqueIds === []) {
            throw ValidationException::withMessages([
                'order_area_ids' => 'Pilih minimal satu area rekomendasi.',
            ]);
        }

        if (count($uniqueIds) > $maxAreas) {
            throw ValidationException::withMessages([
                'order_area_ids' => "Pelanggan dapat memilih maksimal {$maxAreas} area per pesanan.",
            ]);
        }

        return DB::transaction(function () use ($customer, $order, $uniqueIds): Collection {
            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status !== OrderStatus::AwaitingAreaChoice) {
                throw ValidationException::withMessages([
                    'order' => 'Pesanan tidak berada pada tahap pemilihan area.',
                ]);
            }

            if ($lockedOrder->area_choice_due_at !== null && now()->greaterThan($lockedOrder->area_choice_due_at)) {
                throw ValidationException::withMessages([
                    'order' => 'Batas waktu pemilihan area sudah terlewati. Pesanan memerlukan tindak lanjut refund penuh.',
                ]);
            }

            // Enforce same-order ownership & customer visibility (FR-04 & AC-39).
            $chosen = OrderArea::query()
                ->where('order_id', $lockedOrder->id)
                ->whereIn('id', $uniqueIds)
                ->lockForUpdate()
                ->get();

            if ($chosen->count() !== count($uniqueIds)) {
                throw ValidationException::withMessages([
                    'order_area_ids' => 'Area yang dipilih tidak valid atau bukan milik pesanan ini.',
                ]);
            }

            foreach ($chosen as $candidate) {
                if ($candidate->status !== OrderAreaStatus::Sent) {
                    throw ValidationException::withMessages([
                        'order_area_ids' => 'Hanya rekomendasi area yang sudah dikirim admin yang dapat dipilih.',
                    ]);
                }
            }

            $rounds = $chosen->pluck('recommendation_round')->unique();

            if ($rounds->count() > 1) {
                throw ValidationException::withMessages([
                    'order_area_ids' => 'Area yang dipilih harus berasal dari putaran rekomendasi aktif yang sama.',
                ]);
            }

            $activeRound = (int) $rounds->first();
            $selectedAt = now();

            OrderArea::query()
                ->where('order_id', $lockedOrder->id)
                ->where('recommendation_round', $activeRound)
                ->where('status', OrderAreaStatus::Sent->value)
                ->whereNotIn('id', $uniqueIds)
                ->update([
                    'status' => OrderAreaStatus::Rejected,
                ]);

            OrderArea::query()
                ->whereIn('id', $uniqueIds)
                ->update([
                    'status' => OrderAreaStatus::Selected,
                    'selected_by' => $customer->id,
                    'selected_at' => $selectedAt,
                ]);

            $lockedOrder->bumpAnalysisInputRevision();

            AuditEvent::record(
                eventType: 'order_areas.selected',
                actor: $customer,
                subject: $lockedOrder,
                orderId: $lockedOrder->id,
                payload: [
                    'brief_version_id' => $lockedOrder->current_brief_version_id,
                    'round' => $activeRound,
                    'selected_order_area_ids' => $uniqueIds,
                    'selected_at' => $selectedAt->toIso8601String(),
                ],
            );

            return OrderArea::query()
                ->with('areaVersion.area')
                ->whereIn('id', $uniqueIds)
                ->orderBy('id')
                ->get();
        });
    }
}
