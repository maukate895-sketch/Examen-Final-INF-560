<?php

use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class)->in('Feature');

function usuarioConRol(string $rol): User
{
    test()->seed(RolesSeeder::class);
    return tap(User::factory()->create())->assignRole($rol);
}

function actuarComo(string $rol): User
{
    return tap(usuarioConRol($rol), fn ($u) => Sanctum::actingAs($u));
}
