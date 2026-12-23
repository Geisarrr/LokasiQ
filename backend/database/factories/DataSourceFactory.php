<?php

namespace Database\Factories;

use App\Enums\DataSourceType;
use App\Enums\PropertyCatalogStatus;
use App\Models\DataSource;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DataSource>
 */
class DataSourceFactory extends Factory
{
    protected $model = DataSource::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'source_'.fake()->unique()->numerify('####'),
            'name' => fake()->company().' Listings',
            'source_type' => DataSourceType::ListingPortal,
            'usage_policy_url' => 'https://example.test/terms',
            'attribution_text' => 'Listing publik terverifikasi',
            'usage_notes' => 'Boleh dikutip dengan tautan sumber asli.',
            'terms_checked_at' => now(),
            'status' => PropertyCatalogStatus::Active,
        ];
    }
}
