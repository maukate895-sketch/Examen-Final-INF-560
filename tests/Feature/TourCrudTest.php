<?php

use App\Models\{Categoria, Guia, Tour};

function datosTour(array $extra = []): array
{
    return array_merge([
        'categoria_id' => Categoria::factory()->create()->id,
        'guia_id' => Guia::factory()->create()->id,
        'nombre' => 'Cerro Rico clásico', 'precio' => 120.5,
        'duracion_horas' => 4, 'cupos' => 10,
        'fecha' => now()->addWeeks(2)->toDateString(),
    ], $extra);
}

it('el operador crea un tour (201)', function () {
    actuarComo('operador');
    $this->postJson('/api/v1/tours', datosTour())->assertCreated()
        ->assertJsonPath('data.nombre', 'Cerro Rico clásico');
});

it('crear tour con datos inválidos devuelve 422', function () {
    actuarComo('operador');
    $this->postJson('/api/v1/tours', ['nombre' => ''])->assertStatus(422)
        ->assertJsonValidationErrors(['nombre', 'precio']);
});

it('cualquier usuario autenticado lista y ve un tour', function () {
    actuarComo('cliente');
    $tour = Tour::factory()->create();
    $this->getJson('/api/v1/tours')->assertOk();
    $this->getJson("/api/v1/tours/{$tour->id}")->assertOk()->assertJsonPath('data.id', $tour->id);
});

it('el operador actualiza un tour', function () {
    actuarComo('operador');
    $tour = Tour::factory()->create();
    $this->putJson("/api/v1/tours/{$tour->id}", ['nombre' => 'Nuevo nombre'])
        ->assertOk()->assertJsonPath('data.nombre', 'Nuevo nombre');
});

it('el operador elimina un tour con soft delete (204)', function () {
    actuarComo('operador');
    $tour = Tour::factory()->create();
    $this->deleteJson("/api/v1/tours/{$tour->id}")->assertNoContent();
    $this->assertSoftDeleted('tours', ['id' => $tour->id]);
});

it('un tour inexistente devuelve 404 JSON', function () {
    actuarComo('operador');
    $this->getJson('/api/v1/tours/99999')->assertNotFound()
        ->assertJson(['message' => 'Recurso no encontrado.']);
});

it('crea una reserva en el recurso anidado de tours', function () {
    actuarComo('cliente');
    $tour = Tour::factory()->create();
    $this->postJson("/api/v1/tours/{$tour->id}/reservas", ['personas' => 2])
        ->assertCreated()->assertJsonPath('data.estado', 'pendiente');
});
