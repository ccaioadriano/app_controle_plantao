<?php

namespace Database\Factories;

use App\Models\Escala;
use App\Models\PlantaoOverride;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PlantaoOverride>
 */
class PlantaoOverrideFactory extends Factory
{
    public function definition(): array
    {
        return [
            'escala_id' => Escala::factory(),
            'data' => fake()->dateTimeBetween('now', '+1 month'),
            'is_trabalho' => true,
        ];
    }

    public function folga(): static
    {
        return $this->state(['is_trabalho' => false]);
    }
}
