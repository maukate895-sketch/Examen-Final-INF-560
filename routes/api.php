<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\{AuthController, CategoriaController, EstadisticaController, GuiaController,
    ReservaController, ServicioController, TourController, TourReservaController};

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/me', [AuthController::class, 'me']);

        Route::apiResource('tours', TourController::class);
        Route::post('tours/{tour}/imagen', [TourController::class, 'subirImagen']);
        Route::apiResource('categorias', CategoriaController::class);
        Route::apiResource('guias', GuiaController::class);
        Route::apiResource('servicios', ServicioController::class);

        Route::apiResource('tours.reservas', TourReservaController::class)->shallow()->only(['index', 'store']);
        Route::apiResource('reservas', ReservaController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::post('reservas/{reserva}/confirmar', [ReservaController::class, 'confirmar']);

        Route::get('estadisticas', EstadisticaController::class)->middleware('role:admin');
    });
});
