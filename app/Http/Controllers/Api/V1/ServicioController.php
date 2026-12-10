<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServicioRequest;
use App\Http\Requests\UpdateServicioRequest;
use App\Http\Resources\ServicioResource;
use App\Models\Servicio;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Servicio::class);

        $servicios = Servicio::query()
            ->when($request->q, fn ($query, $texto) =>
                $query->where('nombre', 'ilike', "%{$texto}%")
            )
            ->orderBy('nombre')
            ->paginate(min($request->integer('per_page', 15), 100));

        return ServicioResource::collection($servicios);
    }

    public function store(StoreServicioRequest $request)
    {
        $servicio = Servicio::create($request->validated());

        return (new ServicioResource($servicio))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Servicio $servicio)
    {
        $this->authorize('view', $servicio);

        return new ServicioResource($servicio);
    }

    public function update(UpdateServicioRequest $request, Servicio $servicio)
    {
        $servicio->update($request->validated());

        return new ServicioResource($servicio);
    }

    public function destroy(Servicio $servicio)
    {
        $this->authorize('delete', $servicio);

        $servicio->delete();

        return response()->noContent();
    }
}