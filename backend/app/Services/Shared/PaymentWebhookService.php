<?php

namespace App\Services\Shared;

use App\Enums\OrderStatus;
use App\Enums\PaymentEventStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\AuditEvent;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentEvent;
use App\Models\User;
use App\Notifications\OrderMilestoneNotification;
use App\Services\Shared\Payments\PaymentGatewayContract;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class PaymentWebhookService
{
    public function __construct(
        public PaymentGatewayContract $gateway,
        public WorkingHoursCalculator $workingHours,
    ) {}

    /**
     * Process an incoming payment provider webhook idempotently.
     *
     * @param  array<string, mixed>  $payload
     * @return array{http_status: int, processing_status: PaymentEventStatus, event: ?PaymentEvent}
     */
    public function handle(array $payload): array
    {
        $sanitizedPayload = Arr::except($payload, ['signature_key', 'server_key']);

        if (! $this->gateway->verifyWebhookSignature($payload)) {
            $event = PaymentEvent::query()->create([
                'provider' => $this->gateway->provider(),
                'event_type' => (string) ($payload['transaction_status'] ?? 'unknown'),
                'deduplication_key' => 'invalid-sig:'.Str::uuid()->toString(),
                'signature_valid' => false,
                'processing_status' => PaymentEventStatus::RejectedSignature,
                'payload' => $sanitizedPayload,
                'received_at' => now(),
                'processed_at' => now(),
            ]);

            AuditEvent::record(
                eventType: 'payment.webhook_rejected_signature',
                subject: $event,
                payload: ['order_id_ref' => $payload['order_id'] ?? null],
            );

            return [
                'http_status' => 403,
                'processing_status' => PaymentEventStatus::RejectedSignature,
                'event' => $event,
            ];
        }

        $parsed = $this->gateway->parseWebhookPayload($payload);

        return DB::transaction(function () use ($parsed, $sanitizedPayload): array {
            $existingEvent = PaymentEvent::query()
                ->where('deduplication_key', $parsed['deduplication_key'])
                ->lockForUpdate()
                ->first();

            if ($existingEvent !== null) {
                return [
                    'http_status' => 200,
                    'processing_status' => PaymentEventStatus::IgnoredDuplicate,
                    'event' => $existingEvent,
                ];
            }

            /** @var Payment|null $payment */
            $payment = Payment::query()
                ->where('merchant_reference', $parsed['merchant_reference'])
                ->lockForUpdate()
                ->first();

            if ($payment === null) {
                $event = PaymentEvent::query()->create([
                    'provider' => $this->gateway->provider(),
                    'event_type' => $parsed['event_type'],
                    'deduplication_key' => $parsed['deduplication_key'],
                    'signature_valid' => true,
                    'processing_status' => PaymentEventStatus::RejectedMismatch,
                    'payload' => $sanitizedPayload,
                    'provider_occurred_at' => $parsed['occurred_at'],
                    'received_at' => now(),
                    'processed_at' => now(),
                ]);

                return [
                    'http_status' => 200,
                    'processing_status' => PaymentEventStatus::RejectedMismatch,
                    'event' => $event,
                ];
            }

            /** @var Order $order */
            $order = Order::query()->lockForUpdate()->findOrFail($payment->order_id);

            $event = PaymentEvent::query()->create([
                'payment_id' => $payment->id,
                'provider' => $this->gateway->provider(),
                'event_type' => $parsed['event_type'],
                'deduplication_key' => $parsed['deduplication_key'],
                'signature_valid' => true,
                'processing_status' => PaymentEventStatus::Received,
                'payload' => $sanitizedPayload,
                'provider_occurred_at' => $parsed['occurred_at'],
                'received_at' => now(),
            ]);

            if ($parsed['amount_idr'] !== $payment->amount_idr || $parsed['currency'] !== $payment->currency) {
                $event->update([
                    'processing_status' => PaymentEventStatus::RejectedMismatch,
                    'processed_at' => now(),
                ]);

                AuditEvent::record(
                    eventType: 'payment.webhook_amount_mismatch',
                    subject: $payment,
                    orderId: $order->id,
                    payload: [
                        'expected_amount_idr' => $payment->amount_idr,
                        'received_amount_idr' => $parsed['amount_idr'],
                        'expected_currency' => $payment->currency,
                        'received_currency' => $parsed['currency'],
                    ],
                );

                return [
                    'http_status' => 200,
                    'processing_status' => PaymentEventStatus::RejectedMismatch,
                    'event' => $event->fresh(),
                ];
            }

            if ($parsed['status'] === PaymentStatus::Settled) {
                return $this->processSettlement($payment, $order, $event, $parsed);
            }

            if (! $payment->status?->isSettled()) {
                $payment->update([
                    'status' => $parsed['status'],
                    'provider_reference' => $parsed['provider_reference'] ?? $payment->provider_reference,
                    'payment_method' => $parsed['payment_method'] ?? $payment->payment_method,
                ]);
            }

            $event->update([
                'processing_status' => PaymentEventStatus::Processed,
                'processed_at' => now(),
            ]);

            AuditEvent::record(
                eventType: 'payment.status_updated',
                subject: $payment,
                orderId: $order->id,
                payload: ['status' => $parsed['status']->value],
            );

            return [
                'http_status' => 200,
                'processing_status' => PaymentEventStatus::Processed,
                'event' => $event->fresh(),
            ];
        });
    }

    /**
     * @param  array<string, mixed>  $parsed
     * @return array{http_status: int, processing_status: PaymentEventStatus, event: PaymentEvent}
     */
    private function processSettlement(Payment $payment, Order $order, PaymentEvent $event, array $parsed): array
    {
        $settledAt = $payment->settled_at ?? $parsed['occurred_at'];
        $alreadyHasAllocatedPayment = Payment::query()
            ->where('order_id', $order->id)
            ->whereNotNull('allocated_at')
            ->exists();

        $orderAcceptsInitialAllocation = in_array($order->status, [OrderStatus::Draft, OrderStatus::AwaitingPayment], true);

        if ($alreadyHasAllocatedPayment || ! $orderAcceptsInitialAllocation) {
            $reason = $alreadyHasAllocatedPayment
                ? 'Pembayaran sukses tambahan diterima ketika pesanan sudah memiliki pembayaran teralokasi.'
                : "Pembayaran sukses terlambat diterima saat status pesanan sudah {$order->status?->value}.";

            $payment->update([
                'status' => PaymentStatus::Settled,
                'provider_reference' => $parsed['provider_reference'] ?? $payment->provider_reference,
                'payment_method' => $parsed['payment_method'] ?? $payment->payment_method,
                'settled_at' => $settledAt,
                'reconciliation_flagged_at' => now(),
                'reconciliation_reason' => $reason,
            ]);

            $event->update([
                'processing_status' => PaymentEventStatus::FlaggedReconciliation,
                'processed_at' => now(),
            ]);

            AuditEvent::record(
                eventType: 'payment.flagged_for_reconciliation',
                subject: $payment,
                orderId: $order->id,
                reason: $reason,
                payload: [
                    'merchant_reference' => $payment->merchant_reference,
                    'amount_idr' => $payment->amount_idr,
                ],
            );

            return [
                'http_status' => 200,
                'processing_status' => PaymentEventStatus::FlaggedReconciliation,
                'event' => $event->fresh(),
            ];
        }

        $slaStart = $settledAt;
        $areaChoiceDue = $this->workingHours->addWorkingHours(
            $slaStart,
            (int) config('lokasiq.sla.area_choice_hours', 8),
        );
        $reportDue = $this->workingHours->addWorkingHours(
            $slaStart,
            (int) config('lokasiq.sla.report_working_hours', 24),
        );

        $payment->update([
            'status' => PaymentStatus::Settled,
            'provider_reference' => $parsed['provider_reference'] ?? $payment->provider_reference,
            'payment_method' => $parsed['payment_method'] ?? $payment->payment_method,
            'settled_at' => $settledAt,
            'allocated_at' => now(),
        ]);

        $order->update([
            'status' => OrderStatus::PreparingAreas,
            'paid_at' => $settledAt,
            'sla_started_at' => $slaStart,
            'area_choice_due_at' => $areaChoiceDue,
            'original_report_due_at' => $reportDue,
            'current_report_due_at' => $reportDue,
        ]);

        $event->update([
            'processing_status' => PaymentEventStatus::Processed,
            'processed_at' => now(),
        ]);

        AuditEvent::record(
            eventType: 'payment.settled_and_allocated',
            subject: $payment,
            orderId: $order->id,
            payload: [
                'merchant_reference' => $payment->merchant_reference,
                'amount_idr' => $payment->amount_idr,
                'area_choice_due_at' => $areaChoiceDue->toIso8601String(),
                'original_report_due_at' => $reportDue->toIso8601String(),
            ],
        );

        DB::afterCommit(static function () use ($order): void {
            $freshOrder = $order->fresh(['customer']);
            if ($freshOrder === null) {
                return;
            }

            $recipients = User::query()
                ->where('role', UserRole::Admin->value)
                ->where('status', UserStatus::Active->value)
                ->get();

            if ($freshOrder->customer !== null) {
                $recipients = $recipients->push($freshOrder->customer)->unique('id')->values();
            }

            if ($recipients->isNotEmpty()) {
                Notification::send($recipients, new OrderMilestoneNotification($freshOrder, 'payment_verified'));
            }
        });

        return [
            'http_status' => 200,
            'processing_status' => PaymentEventStatus::Processed,
            'event' => $event->fresh(),
        ];
    }
}
