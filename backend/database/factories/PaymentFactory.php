<?php

namespace Database\Factories;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'provider' => 'midtrans',
            'merchant_reference' => 'LQ-PAY-'.strtoupper(Str::random(10)),
            'provider_reference' => null,
            'payment_method' => null,
            'amount_idr' => 1500000,
            'currency' => 'IDR',
            'status' => PaymentStatus::Pending,
            'checkout_url' => 'https://app.sandbox.midtrans.com/snap/v4/redirection/'.Str::uuid(),
            'expires_at' => now()->addHours(24),
        ];
    }

    public function settled(bool $allocated = true): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => PaymentStatus::Settled,
            'provider_reference' => 'MT-'.strtoupper(Str::random(12)),
            'payment_method' => 'bank_transfer',
            'settled_at' => now(),
            'allocated_at' => $allocated ? now() : null,
        ]);
    }
}
