<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\{StoreTourRequest, UpdateTourRequest, SubirImagenRequest};
use App\Http\Resources\TourResource;
use App\Models\Tour;
use App\Services\TourService;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function __construct(private TourService $service) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', Tour::class);
        return TourResource::collection($this->service->listar($request->query()));
    }

    public function store(StoreTourRequest $request)
    {
        $tour = Tour::create($request->validated());
        return (new TourResource($tour->load(['categoria', 'guia'])))->response()->setStatusCode(201);
    }

    public function show(Tour $tour)
    {
        $this->authorize('view', $tour);
        return new TourResource($tour->load(['categoria', 'guia']));
    }

    public function update(UpdateTourRequest $request, Tour $tour)
    {
        $tour->update($request->validated());
        return new TourResource($tour->load(['categoria', 'guia']));
    }

    public function destroy(Tour $tour)
    {
        $this->authorize('delete', $tour);
        $tour->delete();
        return response()->noContent();
    }

    public function subirImagen(SubirImagenRequest $request, Tour $tour)
    {
        $url = $this->service->guardarImagen($tour, $request->file('imagen'));
        return response()->json(['url' => $url], 201);
    }
}
