<?php

namespace Database\Factories;

use App\Models\Servicio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Servicio>
 */
class ServicioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'nombre' => fake()->randomElement(['Almuerzo', 'Transporte', 'Equipo de seguridad', 'Fotografías', 'Seguro de viaje', 'Snack']),
            'precio' => fake()->randomFloat(2, 10, 150),

        ];
    }
}
