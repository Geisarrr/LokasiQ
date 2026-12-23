<?php

namespace Database\Factories;

use App\Models\PartnerProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PartnerProfile>
 */
class PartnerProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->partner(),
            'bio' => fake()->sentence(12),
            'supported_concepts' => ['takeaway', 'dine_in'],
            'accepting_offers' => true,
            'max_active_orders' => 2,
        ];
    }

    public function paused(): static
    {
        return $this->state(fn (array $attributes): array => [
            'accepting_offers' => false,
        ]);
    }
}
