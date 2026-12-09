<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\UpdateReservaRequest;
use App\Http\Resources\ReservaResource;
use App\Models\Reserva;
use App\Services\ReservaService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ReservaController extends Controller
{
    public function __construct(private ReservaService $service) {}

public function index(Request $request)
{
    $this->authorize('viewAny', Reserva::class);
    $user = $request->user();

    $q = Reserva::with(['tour.categoria', 'tour.guia', 'servicios', 'user'])
        ->when(! $user->can('reservas.manage-all'), fn ($b) => $b->where('user_id', $user->id))
        ->when($request->estado, fn ($b, $e) => $b->where('estado', $e));

    $sort = $request->query('sort', '-created_at');
    $col = ltrim($sort, '-');
    if (in_array($col, ['created_at', 'total', 'personas'], true)) {
        $q->orderBy($col, str_starts_with($sort, '-') ? 'desc' : 'asc');
    }

    return ReservaResource::collection($q->paginate(min($request->integer('per_page', 15), 100)));
}

public function show(Reserva $reserva)
{
    $this->authorize('view', $reserva);
    return new ReservaResource($reserva->load(['tour', 'servicios', 'user']));
}

public function update(UpdateReservaRequest $request, Reserva $reserva)
{
    abort_if($reserva->estado !== 'pendiente', 403, 'Solo se pueden editar reservas pendientes.');
    $reserva->update($request->validated());
    return new ReservaResource($reserva->load(['tour', 'servicios']));
}

public function destroy(Reserva $reserva)
{
    $this->authorize('delete', $reserva);
    $reserva->delete();
    return response()->noContent();
}

public function confirmar(Reserva $reserva)
{
    $this->authorize('confirmar', $reserva);
    return new ReservaResource($this->service->confirmar($reserva));
}

}
