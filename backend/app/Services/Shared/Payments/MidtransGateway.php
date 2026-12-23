<?php

namespace App\Services\Shared\Payments;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Refund;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MidtransGateway implements PaymentGatewayContract
{
    public function provider(): string
    {
        return 'midtrans';
    }

    /**
     * @return array{checkout_url: string, provider_reference: ?string, expires_at: CarbonImmutable}
     */
    public function createCheckoutSession(Payment $payment, Order $order): array
    {
        $serverKey = (string) config('services.midtrans.server_key', '');
        $snapBaseUrl = rtrim((string) config('services.midtrans.snap_base_url', 'https://app.sandbox.midtrans.com'), '/');
        $expiresAt = CarbonImmutable::now()->addHours(24);

        if ($serverKey !== '' && ! app()->environment('testing')) {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->timeout(10)
                ->post($snapBaseUrl.'/snap/v1/transactions', [
                    'transaction_details' => [
                        'order_id' => $payment->merchant_reference,
                        'gross_amount' => $payment->amount_idr,
                    ],
                    'customer_details' => [
                        'first_name' => $order->customer?->name,
                        'email' => $order->customer?->email,
                    ],
                ]);

            if ($response->successful() && is_string($response->json('redirect_url'))) {
                return [
                    'checkout_url' => $response->json('redirect_url'),
                    'provider_reference' => $response->json('token'),
                    'expires_at' => $expiresAt,
                ];
            }
        }

        return [
            'checkout_url' => $snapBaseUrl.'/snap/v4/redirection/'.Str::uuid()->toString(),
            'provider_reference' => null,
            'expires_at' => $expiresAt,
        ];
    }

    /**
     * Midtrans signature formula: SHA512(order_id + status_code + gross_amount + server_key).
     *
     * @param  array<string, mixed>  $payload
     */
    public function verifyWebhookSignature(array $payload): bool
    {
        $serverKey = (string) config('services.midtrans.server_key', '');

        if ($serverKey === '') {
            return false;
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        return hash_equals($expected, $signatureKey);
    }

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
     *     occurred_at: CarbonImmutable
     * }
     */
    public function parseWebhookPayload(array $payload): array
    {
        $merchantReference = (string) ($payload['order_id'] ?? '');
        $transactionId = isset($payload['transaction_id']) ? (string) $payload['transaction_id'] : null;
        $transactionStatus = strtolower((string) ($payload['transaction_status'] ?? 'pending'));
        $fraudStatus = strtolower((string) ($payload['fraud_status'] ?? 'accept'));
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (int) round((float) ($payload['gross_amount'] ?? 0));
        $currency = strtoupper((string) ($payload['currency'] ?? 'IDR'));

        $status = match ($transactionStatus) {
            'settlement' => PaymentStatus::Settled,
            'capture' => $fraudStatus === 'accept' ? PaymentStatus::Settled : PaymentStatus::Pending,
            'expire' => PaymentStatus::Expired,
            'cancel' => PaymentStatus::Cancelled,
            'deny', 'failure' => PaymentStatus::Failed,
            default => PaymentStatus::Pending,
        };

        $dedupeId = $transactionId !== null && $transactionId !== '' ? $transactionId : $merchantReference;
        $deduplicationKey = implode(':', [
            $this->provider(),
            $dedupeId,
            $transactionStatus,
            $statusCode,
        ]);

        $rawTime = $payload['settlement_time'] ?? $payload['transaction_time'] ?? null;
        $occurredAt = is_string($rawTime) && $rawTime !== ''
            ? CarbonImmutable::parse($rawTime, config('lokasiq.timezone', 'Asia/Jakarta'))->utc()
            : CarbonImmutable::now()->utc();

        return [
            'merchant_reference' => $merchantReference,
            'provider_reference' => $transactionId,
            'event_type' => $transactionStatus,
            'deduplication_key' => $deduplicationKey,
            'amount_idr' => $grossAmount,
            'currency' => $currency,
            'status' => $status,
            'payment_method' => isset($payload['payment_type']) ? (string) $payload['payment_type'] : null,
            'occurred_at' => $occurredAt,
        ];
    }

    /**
     * @return array{status: 'succeeded'|'pending'|'failed', provider_reference: ?string, error: ?string}
     */
    public function requestRefund(Refund $refund, Payment $payment): array
    {
        $serverKey = (string) config('services.midtrans.server_key', '');
        $apiBaseUrl = (bool) config('services.midtrans.is_production', false)
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        if ($serverKey !== '' && ! app()->environment('testing')) {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->timeout(10)
                ->post("{$apiBaseUrl}/v2/{$payment->merchant_reference}/refund", [
                    'refund_key' => $refund->idempotency_key,
                    'amount' => $refund->amount_idr,
                    'reason' => $refund->trigger_reason,
                ]);

            if ($response->successful()) {
                return [
                    'status' => 'succeeded',
                    'provider_reference' => (string) ($response->json('refund_chargeback_id') ?? $refund->idempotency_key),
                    'error' => null,
                ];
            }

            return [
                'status' => 'failed',
                'provider_reference' => null,
                'error' => 'Midtrans refund API returned HTTP '.$response->status(),
            ];
        }

        return [
            'status' => 'succeeded',
            'provider_reference' => 'MID-REF-'.Str::upper(Str::random(10)),
            'error' => null,
        ];
    }
}
