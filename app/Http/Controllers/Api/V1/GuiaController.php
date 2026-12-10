<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGuiaRequest;
use App\Http\Requests\UpdateGuiaRequest;
use App\Http\Resources\GuiaResource;
use App\Models\Guia;
use Illuminate\Http\Request;

class GuiaController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Guia::class);

        $guias = Guia::query()
            ->when($request->q, fn ($query, $texto) =>
                $query->where('nombre', 'ilike', "%{$texto}%")
            )
            ->orderBy('nombre')
            ->paginate(min($request->integer('per_page', 15), 100));

        return GuiaResource::collection($guias);
    }

    public function store(StoreGuiaRequest $request)
    {
        $guia = Guia::create($request->validated());

        return (new GuiaResource($guia))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Guia $guia)
    {
        $this->authorize('view', $guia);

        return new GuiaResource($guia);
    }

    public function update(UpdateGuiaRequest $request, Guia $guia)
    {
        $guia->update($request->validated());

        return new GuiaResource($guia);
    }

    public function destroy(Guia $guia)
    {
        $this->authorize('delete', $guia);

        $guia->delete();

        return response()->noContent();
    }
}