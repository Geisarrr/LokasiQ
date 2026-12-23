<?php

namespace Database\Factories;

use App\Enums\OrderPropertyStage;
use App\Models\Order;
use App\Models\OrderArea;
use App\Models\OrderProperty;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderProperty>
 */
class OrderPropertyFactory extends Factory
{
    protected $model = OrderProperty::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'property_id' => Property::factory(),
            'order_area_id' => OrderArea::factory(),
            'stage' => OrderPropertyStage::Sourced,
            'rejection_reason' => null,
            'replacement_search_id' => null,
            'added_by' => null,
        ];
    }
}
