<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Brief;
use App\Models\BriefVersion;
use App\Models\Order;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'public_number' => 'LQ-'.now()->format('Y').'-'.strtoupper(Str::random(6)),
            'customer_id' => User::factory()->customer(),
            'brief_id' => Brief::factory(),
            'initial_brief_version_id' => BriefVersion::factory(),
            'current_brief_version_id' => fn (array $attributes) => $attributes['initial_brief_version_id'],
            'package_id' => Package::factory()->active(),
            'total_price_idr' => 1500000,
            'currency' => 'IDR',
            'status' => OrderStatus::AwaitingPayment,
            'terms_snapshot' => [
                'package_code' => 'coffee_starter_v1',
                'package_name' => 'Paket Riset Lokasi Coffee Shop',
                'total_price_idr' => 1500000,
                'sla_working_hours' => 24,
            ],
            'analysis_input_revision' => 1,
        ];
    }

    public function activeInProgress(OrderStatus $status = OrderStatus::SearchingProperties): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => $status,
            'paid_at' => now(),
            'sla_started_at' => now(),
        ]);
    }
}
