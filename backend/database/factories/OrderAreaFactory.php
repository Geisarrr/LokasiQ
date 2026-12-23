<?php

namespace Database\Factories;

use App\Enums\OrderAreaStatus;
use App\Models\AreaVersion;
use App\Models\Order;
use App\Models\OrderArea;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderArea>
 */
class OrderAreaFactory extends Factory
{
    protected $model = OrderArea::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'area_version_id' => AreaVersion::factory(),
            'recommendation_round' => 1,
            'status' => OrderAreaStatus::Draft,
            'recommendation_snapshot' => [
                'rationale' => 'Selaras dengan target pekerja harian dan batas anggaran sewa.',
                'limitations' => 'Perlu verifikasi ketersediaan ruko di lapangan.',
            ],
            'reviewed_by' => null,
            'sent_at' => null,
            'selected_by' => null,
            'selected_at' => null,
            'rejection_reason' => null,
        ];
    }

    public function sent(): static
    {
        return $this->state(fn (): array => [
            'status' => OrderAreaStatus::Sent,
            'sent_at' => now(),
        ]);
    }

    public function selected(): static
    {
        return $this->state(fn (): array => [
            'status' => OrderAreaStatus::Selected,
            'sent_at' => now()->subHour(),
            'selected_at' => now(),
        ]);
    }
}
