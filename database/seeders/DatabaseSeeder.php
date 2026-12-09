<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Guia;
use App\Models\Reserva;
use App\Models\Servicio;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolesSeeder::class);

        $categorias = Categoria::factory(6)->create();
        $guias = Guia::factory(8)->create();
        Servicio::factory(6)->create();

        $tours = Tour::factory(55)->recycle($categorias)->recycle($guias)->create();

        $cliente = User::where('email', 'cliente@turismo.test')->first();
        Reserva::factory(8)->recycle($tours)->create(['user_id' => $cliente->id]);
    }
}