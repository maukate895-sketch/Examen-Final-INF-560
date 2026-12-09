<?php

use App\Models\{Reserva, Servicio, Tour};

it('confirma una reserva, descuenta cupos y calcula el total', function () {
    actuarComo('operador');
    $tour = Tour::factory()->create(['cupos' => 10, 'precio' => 100]);
    $servicio = Servicio::factory()->create(['precio' => 20]);
    $reserva = Reserva::factory()->create(['tour_id' => $tour->id, 'personas' => 2]);
    $reserva->servicios()->attach($servicio->id, ['cantidad' => 2, 'precio_unitario' => 20]);

    $this->postJson("/api/v1/reservas/{$reserva->id}/confirmar")
        ->assertOk()->assertJsonPath('data.estado', 'confirmada')->assertJsonPath('data.total', 240);

    expect($tour->fresh()->cupos)->toBe(8);
});

it('confirmar sin cupos falla (422) y hace rollback', function () {
    actuarComo('operador');
    $tour = Tour::factory()->create(['cupos' => 1]);
    $reserva = Reserva::factory()->create(['tour_id' => $tour->id, 'personas' => 5]);

    $this->postJson("/api/v1/reservas/{$reserva->id}/confirmar")->assertStatus(422);

    expect($reserva->fresh()->estado)->toBe('pendiente')
        ->and($tour->fresh()->cupos)->toBe(1);
});

it('un cliente no puede confirmar reservas (403)', function () {
    actuarComo('cliente');
    $reserva = Reserva::factory()->create();
    $this->postJson("/api/v1/reservas/{$reserva->id}/confirmar")->assertForbidden();
});
