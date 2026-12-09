<?php

use App\Models\{Reserva, User};

it('un cliente no puede crear tours (403)', function () {
    actuarComo('cliente');
    $this->postJson('/api/v1/tours', [])->assertForbidden();
});

it('un cliente no ve la reserva de otro (403)', function () {
    actuarComo('cliente');
    $otro = User::factory()->create()->assignRole('cliente');
    $reserva = Reserva::factory()->create(['user_id' => $otro->id]);
    $this->getJson("/api/v1/reservas/{$reserva->id}")->assertForbidden();
});

it('un cliente solo lista sus propias reservas', function () {
    $yo = actuarComo('cliente');
    Reserva::factory()->count(2)->create(['user_id' => $yo->id]);
    Reserva::factory()->count(3)->create();
    $this->getJson('/api/v1/reservas')->assertOk()->assertJsonCount(2, 'data');
});

it('el admin accede a las estadísticas', function () {
    actuarComo('admin');
    $this->getJson('/api/v1/estadisticas')->assertOk()
        ->assertJsonStructure(['total_reservas', 'ingresos', 'por_estado', 'tours_mas_reservados']);
});

it('el operador no accede a las estadísticas (403)', function () {
    actuarComo('operador');
    $this->getJson('/api/v1/estadisticas')->assertForbidden()->assertJsonStructure(['message']);
});
