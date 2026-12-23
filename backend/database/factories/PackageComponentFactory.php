<?php

namespace Database\Factories;

use App\Models\Package;
use App\Models\PackageComponent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PackageComponent>
 */
class PackageComponentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'package_id' => Package::factory(),
            'code' => 'comp_'.fake()->unique()->lexify('????'),
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'price_idr' => 500000,
            'sort_order' => 1,
        ];
    }
}
