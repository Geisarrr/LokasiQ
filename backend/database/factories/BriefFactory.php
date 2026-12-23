<?php

namespace Database\Factories;

use App\Enums\CoffeeConcept;
use App\Models\Brief;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Brief>
 */
class BriefFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => User::factory()->customer(),
            'title' => 'Kedai '.fake()->word(),
            'draft_payload' => [
                'concept' => CoffeeConcept::Takeaway->value,
                'cities' => ['Jakarta Selatan'],
                'annual_rent_budget_idr' => 150000000,
                'min_size_sqm' => 35,
                'target_customers' => 'Pekerja kantor dan komuter pagi',
                'mandatory_criteria' => ['Akses jalan utama', 'Listrik minimal 5.500 VA'],
                'optional_preferences' => ['Dekat stasiun KRL/MRT'],
            ],
        ];
    }
}
