<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservaRequest;
use App\Http\Resources\ReservaResource;
use App\Models\Tour;
use App\Services\ReservaService;
use Illuminate\Http\Request;

class TourReservaController extends Controller
{
    public function index(Request $request, Tour $tour)
    {
        $user = $request->user();
        $q = $tour->reservas()->with(['user', 'servicios'])
            ->when(! $user->can('reservas.manage-all'), fn($b) => $b->where('user_id', $user->id));
        return ReservaResource::collection($q->paginate(15));
    }

    public function store(StoreReservaRequest $request, Tour $tour, ReservaService $service)
    {
        $reserva = $service->crear($request->user(), $tour, $request->validated());
        return (new ReservaResource($reserva))->response()->setStatusCode(201);
    }
}
