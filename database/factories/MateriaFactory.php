<?php

namespace Database\Factories;

use App\Models\Carrera;
use App\Models\Materia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Materia>
 */
class MateriaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'carrera_id' => Carrera::factory(),
            'codigo' => strtoupper(fake()->unique()->bothify('MAT-###')),
            'nombre' => fake()->words(3, true),
            'nivel' => fake()->numberBetween(1, 8),
        ];
    }
}
