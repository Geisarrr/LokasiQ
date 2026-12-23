<?php

namespace Database\Factories;

use App\Enums\AreaStatus;
use App\Models\Area;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Area>
 */
class AreaFactory extends Factory
{
    protected $model = Area::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Koridor '.fake()->unique()->streetName();

        return [
            'code' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'name' => $name,
            'city' => 'Jakarta Selatan',
            'status' => AreaStatus::Active,
            'created_by' => null,
        ];
    }

    public function archived(): static
    {
        return $this->state(fn (): array => [
            'status' => AreaStatus::Archived,
        ]);
    }
}
