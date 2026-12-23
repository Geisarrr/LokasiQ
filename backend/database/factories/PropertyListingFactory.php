<?php

namespace Database\Factories;

use App\Models\DataSource;
use App\Models\Property;
use App\Models\PropertyListing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PropertyListing>
 */
class PropertyListingFactory extends Factory
{
    protected $model = PropertyListing::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'data_source_id' => DataSource::factory(),
            'external_reference' => 'EXT-'.fake()->unique()->numerify('######'),
            'source_url' => 'https://listings.example.test/item/'.fake()->numerify('####'),
            'contact_name' => fake()->name(),
            'contact_channel' => 'whatsapp',
            'contact_value' => '0812'.fake()->numerify('########'),
            'contact_share_allowed' => false,
            'contact_permission_source' => null,
            'contact_permission_at' => null,
            'stated_price_idr' => 120_000_000,
            'rent_period' => 'yearly',
            'stated_area_sqm' => 60.0,
            'stated_details' => ['electricity_va' => 4400, 'water_source' => 'PDAM'],
            'last_seen_at' => now(),
        ];
    }

    public function shareableContact(): static
    {
        return $this->state(fn (): array => [
            'contact_share_allowed' => true,
            'contact_permission_source' => 'Persetujuan WhatsApp agen',
            'contact_permission_at' => now(),
        ]);
    }
}
