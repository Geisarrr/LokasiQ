<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderComponent;
use App\Models\PackageComponent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderComponent>
 */
class OrderComponentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'package_component_id' => PackageComponent::factory(),
            'code' => 'property_search',
            'name' => 'Pencarian & Verifikasi Properti',
            'description' => 'Kurasi dan verifikasi jarak jauh properti sewa.',
            'price_idr' => 600000,
            'sort_order' => 1,
            'created_at' => now(),
        ];
    }
}
