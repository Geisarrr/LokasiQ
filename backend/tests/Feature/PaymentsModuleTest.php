<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentEventStatus;
use App\Enums\PaymentStatus;
use App\Models\Brief;
use App\Models\BriefVersion;
use App\Models\Order;
use App\Models\Package;
use App\Models\Payment;
use App\Models\PaymentEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentsModuleTest extends TestCase
{
    use RefreshDatabase;

    private string $serverKey = 'SB-Mid-server-test-secret-key';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.midtrans.server_key' => $this->serverKey,
            'lokasiq.sla.holidays' => ['2026-10-26'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function midtransPayload(
        string $merchantReference,
        int $amountIdr,
        string $transactionStatus = 'settlement',
        string $transactionId = 'mt-tx-001',
        string $settlementTime = '2026-10-23 15:00:00',
        ?string $overrideSignature = null,
    ): array {
        $statusCode = $transactionStatus === 'settlement' ? '200' : '201';
        $grossAmount = number_format($amountIdr, 2, '.', '');
        $signature = $overrideSignature ?? hash('sha512', $merchantReference.$statusCode.$grossAmount.$this->serverKey);

        return [
            'order_id' => $merchantReference,
            'transaction_id' => $transactionId,
            'transaction_status' => $transactionStatus,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'currency' => 'IDR',
            'payment_type' => 'bank_transfer',
            'fraud_status' => 'accept',
            'settlement_time' => $settlementTime,
            'signature_key' => $signature,
        ];
    }

    private function createAwaitingPaymentOrder(User $customer, int $totalPriceIdr = 1500000): Order
    {
        $brief = Brief::factory()->create(['customer_id' => $customer->id]);
        $version = BriefVersion::factory()->create(['brief_id' => $brief->id, 'version' => 1]);
        $package = Package::factory()->active()->withStandardComponents(600000, 550000, 350000)->create();

        return Order::factory()->create([
            'customer_id' => $customer->id,
            'brief_id' => $brief->id,
            'initial_brief_version_id' => $version->id,
            'current_brief_version_id' => $version->id,
            'package_id' => $package->id,
            'total_price_idr' => $totalPriceIdr,
            'status' => OrderStatus::AwaitingPayment,
        ]);
    }

    public function test_customer_can_initiate_payment_and_other_customer_is_forbidden(): void
    {
        $owner = User::factory()->customer()->create();
        $other = User::factory()->customer()->create();
        $order = $this->createAwaitingPaymentOrder($owner);

        $this->actingAs($other)
            ->post("/pelanggan/pesanan/{$order->id}/bayar")
            ->assertForbidden();

        $response = $this->actingAs($owner)
            ->post("/pelanggan/pesanan/{$order->id}/bayar");

        $response->assertRedirect(route('customer.payment', ['order' => $order->id]))
            ->assertSessionHas('status')
            ->assertSessionHas('payment_checkout_url')
            ->assertSessionHas('payment_reference');

        $payment = Payment::query()->where('order_id', $order->id)->firstOrFail();
        $this->assertSame(PaymentStatus::Pending, $payment->status);
        $this->assertSame(1500000, $payment->amount_idr);
        $this->assertNull($payment->allocated_at);

        // Browser visit to payment status page must never mark the order as paid (FR-03).
        $this->actingAs($owner)
            ->get("/pelanggan/pesanan/{$order->id}/pembayaran?status=settlement")
            ->assertOk();

        $this->assertSame(OrderStatus::AwaitingPayment, $order->fresh()->status);
        $this->assertNull($order->fresh()->paid_at);

        $this->assertDatabaseHas('audit_events', [
            'order_id' => $order->id,
            'actor_id' => $owner->id,
            'event_type' => 'payment.initiated',
        ]);
    }

    public function test_settlement_webhook_allocates_payment_calculates_working_hours_sla_and_is_idempotent(): void
    {
        $customer = User::factory()->customer()->create();
        $order = $this->createAwaitingPaymentOrder($customer);
        $payment = Payment::factory()->create([
            'order_id' => $order->id,
            'amount_idr' => 1500000,
        ]);

        // Friday 2026-10-23 15:00 WIB (+2h Fri -> skips Sat/Sun + Mon 2026-10-26 holiday -> Tue 2026-10-27 15:00 WIB for +8h!)
        $payload = $this->midtransPayload(
            merchantReference: $payment->merchant_reference,
            amountIdr: 1500000,
            transactionStatus: 'settlement',
            transactionId: 'mt-tx-ac03',
            settlementTime: '2026-10-23 15:00:00',
        );

        $this->postJson('/webhooks/midtrans', $payload)
            ->assertOk()
            ->assertJson(['status' => PaymentEventStatus::Processed->value]);

        $payment->refresh();
        $order->refresh();

        $this->assertSame(PaymentStatus::Settled, $payment->status);
        $this->assertNotNull($payment->allocated_at);
        $this->assertSame('mt-tx-ac03', $payment->provider_reference);
        $this->assertSame(OrderStatus::PreparingAreas, $order->status);
        $this->assertNotNull($order->paid_at);

        // +8 working hours from Fri 15:00 WIB (with Mon holiday) = Tue 2026-10-27 15:00 WIB
        $this->assertSame(
            '2026-10-27 15:00:00',
            $order->area_choice_due_at->timezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
        );
        // +24 working hours from Fri 15:00 WIB (with Mon holiday) = Thu 2026-10-29 15:00 WIB
        $this->assertSame(
            '2026-10-29 15:00:00',
            $order->original_report_due_at->timezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
        );
        $this->assertSame(
            $order->original_report_due_at->toIso8601String(),
            $order->current_report_due_at->toIso8601String(),
        );

        $firstSlaStart = $order->sla_started_at->toIso8601String();

        // Duplicate callback (AC-03) must return 200 ignored_duplicate without creating duplicate state.
        $this->postJson('/webhooks/midtrans', $payload)
            ->assertOk()
            ->assertJson(['status' => PaymentEventStatus::IgnoredDuplicate->value]);

        $this->assertSame(1, PaymentEvent::query()->count());
        $this->assertSame(1, Payment::query()->where('order_id', $order->id)->whereNotNull('allocated_at')->count());
        $this->assertSame($firstSlaStart, $order->fresh()->sla_started_at->toIso8601String());
    }

    public function test_webhook_with_invalid_signature_is_rejected_with_403(): void
    {
        $customer = User::factory()->customer()->create();
        $order = $this->createAwaitingPaymentOrder($customer);
        $payment = Payment::factory()->create([
            'order_id' => $order->id,
            'amount_idr' => 1500000,
        ]);

        $payload = $this->midtransPayload(
            merchantReference: $payment->merchant_reference,
            amountIdr: 1500000,
            overrideSignature: 'invalid-signature-value',
        );

        $this->postJson('/webhooks/midtrans', $payload)
            ->assertForbidden()
            ->assertJson(['status' => PaymentEventStatus::RejectedSignature->value]);

        $this->assertSame(PaymentStatus::Pending, $payment->fresh()->status);
        $this->assertSame(OrderStatus::AwaitingPayment, $order->fresh()->status);

        $event = PaymentEvent::query()->firstOrFail();
        $this->assertFalse($event->signature_valid);
        $this->assertArrayNotHasKey('signature_key', $event->payload);
    }

    public function test_webhook_with_amount_mismatch_is_rejected_without_activating_order(): void
    {
        $customer = User::factory()->customer()->create();
        $order = $this->createAwaitingPaymentOrder($customer, 1500000);
        $payment = Payment::factory()->create([
            'order_id' => $order->id,
            'amount_idr' => 1500000,
        ]);

        $payload = $this->midtransPayload(
            merchantReference: $payment->merchant_reference,
            amountIdr: 100000,
            transactionId: 'mt-tx-mismatch',
        );

        $this->postJson('/webhooks/midtrans', $payload)
            ->assertOk()
            ->assertJson(['status' => PaymentEventStatus::RejectedMismatch->value]);

        $this->assertSame(PaymentStatus::Pending, $payment->fresh()->status);
        $this->assertSame(OrderStatus::AwaitingPayment, $order->fresh()->status);
        $this->assertDatabaseHas('audit_events', [
            'order_id' => $order->id,
            'event_type' => 'payment.webhook_amount_mismatch',
        ]);
    }

    public function test_second_settled_payment_is_flagged_for_reconciliation_without_resetting_sla(): void
    {
        $customer = User::factory()->customer()->create();
        $order = $this->createAwaitingPaymentOrder($customer);

        $firstPayment = Payment::factory()->create([
            'order_id' => $order->id,
            'amount_idr' => 1500000,
        ]);
        $secondPayment = Payment::factory()->create([
            'order_id' => $order->id,
            'amount_idr' => 1500000,
        ]);

        $this->postJson('/webhooks/midtrans', $this->midtransPayload(
            merchantReference: $firstPayment->merchant_reference,
            amountIdr: 1500000,
            transactionId: 'mt-tx-first',
            settlementTime: '2026-10-23 10:00:00',
        ))->assertOk();

        $orderAfterFirst = $order->fresh();
        $originalSlaStart = $orderAfterFirst->sla_started_at->toIso8601String();
        $originalDue = $orderAfterFirst->original_report_due_at->toIso8601String();

        // Second settled payment arrives later (AC-42): must go to reconciliation, never reset SLA.
        $this->postJson('/webhooks/midtrans', $this->midtransPayload(
            merchantReference: $secondPayment->merchant_reference,
            amountIdr: 1500000,
            transactionId: 'mt-tx-second',
            settlementTime: '2026-10-23 14:00:00',
        ))
            ->assertOk()
            ->assertJson(['status' => PaymentEventStatus::FlaggedReconciliation->value]);

        $secondPayment->refresh();
        $this->assertSame(PaymentStatus::Settled, $secondPayment->status);
        $this->assertNull($secondPayment->allocated_at);
        $this->assertNotNull($secondPayment->reconciliation_flagged_at);

        $order->refresh();
        $this->assertSame($originalSlaStart, $order->sla_started_at->toIso8601String());
        $this->assertSame($originalDue, $order->original_report_due_at->toIso8601String());
        $this->assertSame(1, Payment::query()->where('order_id', $order->id)->whereNotNull('allocated_at')->count());

        $this->assertDatabaseHas('audit_events', [
            'order_id' => $order->id,
            'event_type' => 'payment.flagged_for_reconciliation',
        ]);
    }

    public function test_expired_payment_does_not_start_order_and_allows_retry(): void
    {
        $customer = User::factory()->customer()->create();
        $order = $this->createAwaitingPaymentOrder($customer);
        $payment = Payment::factory()->create([
            'order_id' => $order->id,
            'amount_idr' => 1500000,
        ]);

        $this->postJson('/webhooks/midtrans', $this->midtransPayload(
            merchantReference: $payment->merchant_reference,
            amountIdr: 1500000,
            transactionStatus: 'expire',
            transactionId: 'mt-tx-expired',
        ))
            ->assertOk()
            ->assertJson(['status' => PaymentEventStatus::Processed->value]);

        $this->assertSame(PaymentStatus::Expired, $payment->fresh()->status);
        $this->assertSame(OrderStatus::AwaitingPayment, $order->fresh()->status);

        // Customer can create a fresh payment attempt after the previous one expired.
        $this->actingAs($customer)
            ->post("/pelanggan/pesanan/{$order->id}/bayar")
            ->assertRedirect(route('customer.payment', ['order' => $order->id]));

        $this->assertSame(2, Payment::query()->where('order_id', $order->id)->count());
    }
}
