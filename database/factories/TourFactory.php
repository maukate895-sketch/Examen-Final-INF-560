<?php

namespace Database\Factories;

use App\Models\Tour;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Categoria;
use App\Models\Guia;
/**
 * @extends Factory<Tour>
 */
class TourFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'categoria_id' => Categoria::factory(),
            'guia_id' => Guia::factory(),
            'nombre' => fake()->randomElement(['Cerro Rico', 'Casa de la Moneda', 'Lagunas de Tarapaya', 'Ingenio San Marcos', 'Cascada de Yocalla']) . ' ' . fake()->unique()->numberBetween(1, 99999),
            'descripcion' => fake()->paragraph(),
            'precio' => fake()->randomFloat(2, 50, 600),
            'duracion_horas' => fake()->numberBetween(2, 12),
            'cupos' => fake()->numberBetween(5, 30),
            'fecha' => fake()->dateTimeBetween('+1 week', '+6 months'),

        ];
    }
}
