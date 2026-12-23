<?php

namespace App\Services\Shared\Payments;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Refund;
use Carbon\CarbonInterface;

interface PaymentGatewayContract
{
    public function provider(): string;

    /**
     * @return array{checkout_url: string, provider_reference: ?string, expires_at: CarbonInterface}
     */
    public function createCheckoutSession(Payment $payment, Order $order): array;

    /**
     * @param  array<string, mixed>  $payload
     */
    public function verifyWebhookSignature(array $payload): bool;

    /**
     * @param  array<string, mixed>  $payload
     * @return array{
     *     merchant_reference: string,
     *     provider_reference: ?string,
     *     event_type: string,
     *     deduplication_key: string,
     *     amount_idr: int,
     *     currency: string,
     *     status: PaymentStatus,
     *     payment_method: ?string,
     *     occurred_at: CarbonInterface
     * }
     */
    public function parseWebhookPayload(array $payload): array;

    /**
     * Request a refund from the payment gateway using the refund's idempotency key.
     *
     * @return array{status: 'succeeded'|'pending'|'failed', provider_reference: ?string, error: ?string}
     */
    public function requestRefund(Refund $refund, Payment $payment): array;
}
