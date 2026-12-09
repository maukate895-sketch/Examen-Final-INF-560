<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Reserva;
use App\Models\Tour;
use Illuminate\Support\Facades\DB;
class EstadisticaController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        return response()->json([
            'total_reservas' => Reserva::count(),
            'ingresos' => (float) Reserva::where('estado', 'confirmada')->sum('total'),
            'por_estado' => Reserva::select('estado', DB::raw('count(*) as total'))
                ->groupBy('estado')->pluck('total', 'estado'),
            'tours_mas_reservados' => Tour::withCount('reservas')
                ->orderByDesc('reservas_count')->limit(5)
                ->get(['id', 'nombre'])->map->only(['id', 'nombre', 'reservas_count']),
        ]);
    }
}
