<?php

use App\Models\Tour;

it('pagina los tours', function () {
    actuarComo('cliente');
    Tour::factory()->count(20)->create();
    $this->getJson('/api/v1/tours?per_page=5')->assertOk()
        ->assertJsonCount(5, 'data')->assertJsonPath('meta.per_page', 5);
});

it('busca por texto con ?q', function () {
    actuarComo('cliente');
    Tour::factory()->create(['nombre' => 'Lagunas de Tarapaya especial']);
    Tour::factory()->count(3)->create(['nombre' => 'Otro tour']);
    $this->getJson('/api/v1/tours?q=tarapaya')->assertOk()->assertJsonCount(1, 'data');
});

it('ordena por precio descendente con ?sort=-precio', function () {
    actuarComo('cliente');
    Tour::factory()->create(['precio' => 100]);
    Tour::factory()->create(['precio' => 500]);
    Tour::factory()->create(['precio' => 300]);
    $precios = collect($this->getJson('/api/v1/tours?sort=-precio')->json('data'))->pluck('precio')->all();
    expect($precios)->toEqual([500, 300, 100]);
});
