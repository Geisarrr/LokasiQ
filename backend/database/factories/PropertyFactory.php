<?php

namespace Database\Factories;

use App\Enums\CoordinatePrecision;
use App\Enums\PropertyCatalogStatus;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    protected $model = Property::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'canonical_code' => 'PROP-'.fake()->unique()->numerify('#####'),
            'name' => 'Ruko '.fake()->streetName(),
            'address' => fake()->streetAddress().', Jakarta Selatan',
            'city' => 'Jakarta Selatan',
            'unit_reference' => 'Unit A1',
            'latitude' => -6.2451000,
            'longitude' => 106.8049000,
            'coordinate_precision' => CoordinatePrecision::Exact,
            'status' => PropertyCatalogStatus::Active,
            'metadata' => ['floors' => 2],
        ];
    }
}
