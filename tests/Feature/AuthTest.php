<?php

use App\Models\User;
use Database\Seeders\RolesSeeder;

it('registra un cliente y devuelve token', function () {
    $this->seed(RolesSeeder::class);
    $this->postJson('/api/v1/auth/register', [
        'name' => 'Ana', 'email' => 'ana@test.com',
        'password' => 'password123', 'password_confirmation' => 'password123',
    ])->assertCreated()->assertJsonStructure(['user', 'token'])
      ->assertJsonPath('user.roles.0', 'cliente');
});

it('rechaza registro con datos inválidos (422)', function () {
    $this->postJson('/api/v1/auth/register', ['email' => 'no-es-email'])
        ->assertStatus(422)->assertJsonStructure(['message', 'errors']);
});

it('hace login con credenciales correctas', function () {
    User::factory()->create(['email' => 'a@test.com', 'password' => bcrypt('password123')]);
    $this->postJson('/api/v1/auth/login', ['email' => 'a@test.com', 'password' => 'password123'])
        ->assertOk()->assertJsonStructure(['user', 'token']);
});

it('rechaza login con credenciales incorrectas (401)', function () {
    User::factory()->create(['email' => 'a@test.com']);
    $this->postJson('/api/v1/auth/login', ['email' => 'a@test.com', 'password' => 'mal'])
        ->assertUnauthorized();
});

it('bloquea el login tras 5 intentos (429)', function () {
    foreach (range(1, 5) as $_) {
        $this->postJson('/api/v1/auth/login', ['email' => 'x@x.com', 'password' => 'mal']);
    }
    $this->postJson('/api/v1/auth/login', ['email' => 'x@x.com', 'password' => 'mal'])
        ->assertStatus(429)->assertJsonStructure(['message']);
});

it('me sin token devuelve 401 y con token devuelve el usuario', function () {
    $this->getJson('/api/v1/auth/me')->assertUnauthorized();
    $u = actuarComo('cliente');
    $this->getJson('/api/v1/auth/me')->assertOk()->assertJsonPath('data.email', $u->email);
});

it('logout elimina el token (204)', function () {
    $user = usuarioConRol('cliente');
    $token = $user->createToken('api')->plainTextToken;
    $this->withToken($token)->postJson('/api/v1/auth/logout')->assertNoContent();
    expect($user->tokens()->count())->toBe(0);
});
