<?php

namespace Database\Factories;

use App\Enums\CoffeeConcept;
use App\Models\Brief;
use App\Models\BriefVersion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BriefVersion>
 */
class BriefVersionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'brief_id' => Brief::factory(),
            'version' => 1,
            'concept' => CoffeeConcept::DineIn,
            'schema_version' => 1,
            'requirements' => [
                'cities' => ['Jakarta Selatan', 'Kota Tangerang Selatan'],
                'annual_rent_budget_idr' => 180000000,
                'min_size_sqm' => 70,
                'target_customers' => 'Mahasiswa dan pekerja kreatif',
                'mandatory_criteria' => ['Area duduk minimal 25 kursi', 'Listrik minimal 5.500 VA'],
                'optional_preferences' => ['Parkir mobil tersedia'],
            ],
            'submitted_at' => now(),
        ];
    }
}
