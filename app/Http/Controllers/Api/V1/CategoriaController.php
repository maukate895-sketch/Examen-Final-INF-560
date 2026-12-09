<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Http\Resources\CategoriaResource;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Categoria::class);
        $q = Categoria::query()
            ->when($request->q, fn($b, $t) => $b->where('nombre', 'ilike', "%$t%"))
            ->orderBy('nombre');
        return CategoriaResource::collection($q->paginate(min($request->integer('per_page', 15), 100)));
    }

    public function store(StoreCategoriaRequest $request)
    {
        return (new CategoriaResource(Categoria::create($request->validated())))->response()->setStatusCode(201);
    }

    public function show(Categoria $categoria)
    {
        $this->authorize('view', $categoria);
        return new CategoriaResource($categoria);
    }

    public function update(UpdateCategoriaRequest $request, Categoria $categoria)
    {
        $categoria->update($request->validated());
        return new CategoriaResource($categoria);
    }

    public function destroy(Categoria $categoria)
    {
        $this->authorize('delete', $categoria);
        $categoria->delete();
        return response()->noContent();
    }
}
