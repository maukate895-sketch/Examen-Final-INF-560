<?php

use App\Models\Tour;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('sube una imagen válida y devuelve su URL', function () {
    Storage::fake('public');
    actuarComo('operador');
    $tour = Tour::factory()->create();
    $this->postJson("/api/v1/tours/{$tour->id}/imagen", [
        'imagen' => UploadedFile::fake()->image('tour.jpg', 600, 400),
    ])->assertCreated()->assertJsonStructure(['url']);
    Storage::disk('public')->assertExists($tour->fresh()->imagen);
});

it('rechaza archivos que no son imagen (422)', function () {
    Storage::fake('public');
    actuarComo('operador');
    $tour = Tour::factory()->create();
    $this->postJson("/api/v1/tours/{$tour->id}/imagen", [
        'imagen' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
    ])->assertStatus(422);
});
