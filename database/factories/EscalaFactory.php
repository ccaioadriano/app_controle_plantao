<?php

namespace Database\Factories;

use App\Models\Escala;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Escala>
 */
class EscalaFactory extends Factory
{
    public function definition(): array
    {
        $tipo = fake()->randomElement(['12_36', '12_60']);
        $ciclos = ['12_36' => 2, '12_60' => 3];

        return [
            'nome' => fake()->company(),
            'tipo_escala' => $tipo,
            'ciclo_dias' => $ciclos[$tipo],
            'data_inicio' => fake()->dateTimeBetween('-6 months', 'now'),
            'cor' => fake()->randomElement(['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899']),
            'ativo' => true,
        ];
    }

    public function inativo(): static
    {
        return $this->state(['ativo' => false]);
    }

    public function customizado(int $cicloDias = 4): static
    {
        return $this->state([
            'tipo_escala' => 'customizado',
            'ciclo_dias' => $cicloDias,
        ]);
    }
}
