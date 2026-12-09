<?php

namespace Database\Factories;

use App\Models\Guia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Guia>
 */
class GuiaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->name(),
            'telefono' => '7' . fake()->numerify('#######'),
            'idiomas' => fake()->randomElement(['es', 'es,en', 'es,qu', 'es,en,qu']),

        ];
    }
}
