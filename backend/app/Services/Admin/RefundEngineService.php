<?php

namespace App\Services\Admin;

use App\Enums\OrderStatus;
use App\Enums\RefundStatus;
use App\Enums\WorkEventType;
use App\Models\AuditEvent;
use App\Models\Order;
use App\Models\OrderComponent;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\RefundItem;
use App\Models\SupportRequest;
use App\Models\User;
use App\Notifications\OrderMilestoneNotification;
use App\Services\Shared\Payments\PaymentGatewayContract;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class RefundEngineService
{
    public function __construct(
        private readonly PaymentGatewayContract $gateway,
    ) {}

    /**
     * Propose a refund in PendingApproval status without calling the payment gateway (FR-14 / AC-31).
     *
     * @param  array<int, int>  $componentAllocations  Map of [order_component_id => amount_idr]
     */
    public function proposeRefund(
        Order $order,
        string $triggerReason,
        array $componentAllocations,
        ?User $proposer = null,
        ?SupportRequest $supportRequest = null,
        ?string $idempotencyKey = null,
    ): Refund {
        if ($componentAllocations === []) {
            throw ValidationException::withMessages([
                'components' => 'Minimal satu komponen pesanan harus dialokasikan pada pengajuan refund.',
            ]);
        }

        return DB::transaction(function () use (
            $order,
            $triggerReason,
            $componentAllocations,
            $proposer,
            $supportRequest,
            $idempotencyKey,
        ): Refund {
            $lockedOrder = Order::query()
                ->with('components')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $payment = $lockedOrder->payments()->whereNotNull('allocated_at')->lockForUpdate()->first();

            if ($payment === null) {
                throw ValidationException::withMessages([
                    'payment' => 'Tidak ditemukan pembayaran teralokasi untuk pesanan ini.',
                ]);
            }

            $key = $idempotencyKey ?: 'REF-'.$lockedOrder->id.'-'.Str::upper(Str::random(10));

            $existingByKey = Refund::query()->where('idempotency_key', $key)->first();

            if ($existingByKey !== null) {
                return $existingByKey->load('items');
            }

            $orderComponentsById = $lockedOrder->components->keyBy('id');
            $totalAmount = 0;
            $snapshotComponents = [];

            foreach ($componentAllocations as $componentId => $amountIdr) {
                $componentId = (int) $componentId;
                $amountIdr = (int) $amountIdr;

                /** @var OrderComponent|null $component */
                $component = $orderComponentsById->get($componentId);

                // AC-39: Component MUST belong to this order.
                if ($component === null) {
                    throw ValidationException::withMessages([
                        'components' => 'Komponen refund harus berasal dari pesanan yang sama.',
                    ]);
                }

                if ($amountIdr <= 0) {
                    throw ValidationException::withMessages([
                        'components' => 'Nominal refund tiap komponen harus bernilai positif.',
                    ]);
                }

                $alreadyReservedForComponent = $this->reservedAmountForComponent($component->id);
                $remainingComponent = $component->price_idr - $alreadyReservedForComponent;

                if ($amountIdr > $remainingComponent) {
                    throw ValidationException::withMessages([
                        'components' => "Nominal refund komponen {$component->code} melebihi sisa alokasi (tersisa Rp{$remainingComponent}).",
                    ]);
                }

                $totalAmount += $amountIdr;
                $snapshotComponents[] = [
                    'order_component_id' => $component->id,
                    'code' => $component->code,
                    'locked_price_idr' => $component->price_idr,
                    'refund_amount_idr' => $amountIdr,
                ];
            }

            $alreadyReservedPayment = $this->reservedAmountForPayment($payment->id);

            if (($alreadyReservedPayment + $totalAmount) > $payment->amount_idr) {
                throw ValidationException::withMessages([
                    'amount_idr' => 'Total refund dan reservasi aktif tidak boleh melebihi nominal pembayaran awal.',
                ]);
            }

            $refund = Refund::query()->create([
                'order_id' => $lockedOrder->id,
                'payment_id' => $payment->id,
                'support_request_id' => $supportRequest?->id,
                'proposed_by' => $proposer?->id,
                'idempotency_key' => $key,
                'trigger_reason' => $triggerReason,
                'calculation_snapshot' => [
                    'payment_amount_idr' => $payment->amount_idr,
                    'previously_reserved_idr' => $alreadyReservedPayment,
                    'components' => $snapshotComponents,
                ],
                'amount_idr' => $totalAmount,
                'status' => RefundStatus::PendingApproval,
            ]);

            foreach ($componentAllocations as $componentId => $amountIdr) {
                RefundItem::query()->create([
                    'refund_id' => $refund->id,
                    'order_component_id' => (int) $componentId,
                    'amount_idr' => (int) $amountIdr,
                    'created_at' => now(),
                ]);
            }

            AuditEvent::record(
                eventType: 'refund.proposed',
                actor: $proposer,
                subject: $refund,
                orderId: $lockedOrder->id,
                payload: [
                    'amount_idr' => $totalAmount,
                    'trigger_reason' => $triggerReason,
                ],
            );

            return $refund->load('items');
        });
    }

    /**
     * Propose a voluntary cancellation refund based on locked checkout snapshot & work_events (FR-25 / AC-28).
     */
    public function proposeVoluntaryCancellation(User $admin, Order $order, ?SupportRequest $supportRequest = null): Refund
    {
        if (! $admin->isAdmin()) {
            throw ValidationException::withMessages([
                'role' => 'Hanya admin yang dapat menghitung dan mengajukan refund pembatalan.',
            ]);
        }

        $order->load('components.workEvents');
        $searchStarted = $order->hasPropertySearchStarted();

        $allocations = [];

        foreach ($order->components as $component) {
            if (! $searchStarted) {
                // Before property search starts -> full refund of all locked components (AC-28).
                $remaining = $component->price_idr - $this->reservedAmountForComponent($component->id);

                if ($remaining > 0) {
                    $allocations[$component->id] = $remaining;
                }

                continue;
            }

            // After property search starts -> only components that have NOT started/completed (FR-25).
            $hasStartedOrCompleted = $component->workEvents->contains(
                fn ($event): bool => in_array($event->event_type, [WorkEventType::Started, WorkEventType::Completed], true)
            );

            if (! $hasStartedOrCompleted) {
                $remaining = $component->price_idr - $this->reservedAmountForComponent($component->id);

                if ($remaining > 0) {
                    $allocations[$component->id] = $remaining;
                }
            }
        }

        if ($allocations === []) {
            throw ValidationException::withMessages([
                'order' => 'Seluruh komponen pesanan sudah dikerjakan atau sudah direfund.',
            ]);
        }

        return $this->proposeRefund(
            order: $order,
            triggerReason: $searchStarted ? 'voluntary_cancellation_after_search' : 'voluntary_cancellation_before_search',
            componentAllocations: $allocations,
            proposer: $admin,
            supportRequest: $supportRequest,
        );
    }

    /**
     * Approve a pending refund as admin and execute via PaymentGatewayContract outside long DB lock (AC-15, AC-19, AC-31, AC-40).
     */
    public function approveAndExecute(User $admin, Refund $refund): Refund
    {
        if (! $admin->isAdmin()) {
            throw ValidationException::withMessages([
                'role' => 'Hanya admin yang dapat menyetujui dan mengeksekusi refund.',
            ]);
        }

        // Phase 1: Atomically lock payment, verify balances, and reserve funds as Requested.
        [$lockedRefund, $payment, $alreadyFinalized] = DB::transaction(function () use ($admin, $refund): array {
            $lockedRefund = Refund::query()
                ->with(['items.orderComponent', 'payment'])
                ->whereKey($refund->id)
                ->lockForUpdate()
                ->firstOrFail();

            $payment = Payment::query()
                ->whereKey($lockedRefund->payment_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Idempotent: already succeeded -> do NOT call gateway again (AC-19 / AC-31).
            if ($lockedRefund->status === RefundStatus::Succeeded) {
                return [$lockedRefund, $payment, true];
            }

            if (! in_array($lockedRefund->status, [RefundStatus::PendingApproval, RefundStatus::Proposed, RefundStatus::Approved, RefundStatus::Failed], true)) {
                throw ValidationException::withMessages([
                    'refund' => 'Status refund saat ini tidak dapat dieksekusi ulang secara langsung.',
                ]);
            }

            // Verify payment & component balances against all OTHER reserving refunds (AC-40).
            $otherReservedPayment = $this->reservedAmountForPayment($payment->id, excludeRefundId: $lockedRefund->id);

            if (($otherReservedPayment + $lockedRefund->amount_idr) > $payment->amount_idr) {
                throw ValidationException::withMessages([
                    'amount_idr' => 'Total refund melebihi saldo pembayaran yang tersisa.',
                ]);
            }

            foreach ($lockedRefund->items as $item) {
                $otherReservedComponent = $this->reservedAmountForComponent($item->order_component_id, excludeRefundId: $lockedRefund->id);

                if (($otherReservedComponent + $item->amount_idr) > $item->orderComponent->price_idr) {
                    throw ValidationException::withMessages([
                        'components' => "Alokasi refund komponen {$item->orderComponent->code} melebihi sisa nilai komponen.",
                    ]);
                }
            }

            $now = now();

            $lockedRefund->update([
                'approved_by' => $lockedRefund->approved_by ?? $admin->id,
                'approved_at' => $lockedRefund->approved_at ?? $now,
                'requested_at' => $now,
                'status' => RefundStatus::Requested,
                'last_error' => null,
            ]);

            AuditEvent::record(
                eventType: 'refund.approved_and_requested',
                actor: $admin,
                subject: $lockedRefund,
                orderId: $lockedRefund->order_id,
                payload: [
                    'amount_idr' => $lockedRefund->amount_idr,
                    'idempotency_key' => $lockedRefund->idempotency_key,
                ],
            );

            return [$lockedRefund->fresh(), $payment, false];
        });

        if ($alreadyFinalized) {
            return $lockedRefund;
        }

        // Phase 2: Call gateway OUTSIDE the DB transaction (PRD section 10.8).
        try {
            $gatewayResult = $this->gateway->requestRefund($lockedRefund, $payment);
        } catch (Throwable $e) {
            $gatewayResult = [
                'status' => 'failed',
                'provider_reference' => null,
                'error' => $e->getMessage(),
            ];
        }

        // Phase 3: Reconcile gateway outcome (AC-15 & AC-40).
        return DB::transaction(function () use ($admin, $lockedRefund, $payment, $gatewayResult): Refund {
            $ref = Refund::query()->whereKey($lockedRefund->id)->lockForUpdate()->firstOrFail();

            if ($gatewayResult['status'] === 'succeeded') {
                $ref->update([
                    'status' => RefundStatus::Succeeded,
                    'provider_reference' => $gatewayResult['provider_reference'],
                    'completed_at' => now(),
                    'last_error' => null,
                ]);

                // If entire payment has now been refunded, mark order cancelled (without erasing payment settled history!).
                $totalSucceeded = (int) Refund::query()
                    ->where('payment_id', $payment->id)
                    ->where('status', RefundStatus::Succeeded->value)
                    ->sum('amount_idr');

                if ($totalSucceeded >= $payment->amount_idr) {
                    $ref->order()->whereNotIn('status', [OrderStatus::ReportPublished->value])->update([
                        'status' => OrderStatus::Cancelled->value,
                    ]);
                }

                AuditEvent::record(
                    eventType: 'refund.succeeded',
                    actor: $admin,
                    subject: $ref,
                    orderId: $ref->order_id,
                    payload: [
                        'amount_idr' => $ref->amount_idr,
                        'provider_reference' => $ref->provider_reference,
                    ],
                );

                DB::afterCommit(static function () use ($ref): void {
                    $order = $ref->order()->with('customer')->first();
                    if ($order?->customer !== null) {
                        $order->customer->notify(
                            new OrderMilestoneNotification($order, 'refund_succeeded', [
                                'amount_idr' => $ref->amount_idr,
                            ]),
                        );
                    }
                });
            } elseif ($gatewayResult['status'] === 'failed') {
                // AC-15: never claim funds succeeded on API failure.
                $ref->update([
                    'status' => RefundStatus::Failed,
                    'last_error' => $gatewayResult['error'] ?? 'Permintaan refund gateway gagal.',
                ]);

                AuditEvent::record(
                    eventType: 'refund.failed',
                    actor: $admin,
                    subject: $ref,
                    orderId: $ref->order_id,
                    payload: ['error' => $ref->last_error],
                );
            }

            // If 'pending', keep status = Requested reserving funds until reconciled (AC-40).
            return $ref->fresh()->load('items');
        });
    }

    private function reservedAmountForPayment(int $paymentId, ?int $excludeRefundId = null): int
    {
        $query = Refund::query()
            ->where('payment_id', $paymentId)
            ->whereIn('status', [
                RefundStatus::Approved->value,
                RefundStatus::Requested->value,
                RefundStatus::Succeeded->value,
            ]);

        if ($excludeRefundId !== null) {
            $query->whereKeyNot($excludeRefundId);
        }

        return (int) $query->sum('amount_idr');
    }

    private function reservedAmountForComponent(int $orderComponentId, ?int $excludeRefundId = null): int
    {
        $query = RefundItem::query()
            ->where('order_component_id', $orderComponentId)
            ->whereHas('refund', function ($q) use ($excludeRefundId): void {
                $q->whereIn('status', [
                    RefundStatus::Approved->value,
                    RefundStatus::Requested->value,
                    RefundStatus::Succeeded->value,
                ]);

                if ($excludeRefundId !== null) {
                    $q->whereKeyNot($excludeRefundId);
                }
            });

        return (int) $query->sum('amount_idr');
    }
}
