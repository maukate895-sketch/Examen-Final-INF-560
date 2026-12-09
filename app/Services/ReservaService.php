<?php

namespace App\Services;

use App\Models\{Reserva, Servicio, Tour, User};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservaService
{
    public function crear(User $user, Tour $tour, array $data): Reserva
    {
        return DB::transaction(function () use ($user, $tour, $data) {
            $reserva = Reserva::create([
                'user_id' => $user->id,
                'tour_id' => $tour->id,
                'personas' => $data['personas'],
                'estado' => 'pendiente',
            ]);

            foreach ($data['servicios'] ?? [] as $item) {
                $servicio = Servicio::findOrFail($item['id']);
                $reserva->servicios()->attach($servicio->id, [
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $servicio->precio,
                ]);
            }

            return $reserva->load(['tour', 'servicios']);
        });
    }

    public function confirmar(Reserva $reserva): Reserva
    {
        return DB::transaction(function () use ($reserva) {
            $tour = Tour::lockForUpdate()->findOrFail($reserva->tour_id);

            if ($reserva->estado !== 'pendiente') {
                throw ValidationException::withMessages(['estado' => ['Solo se pueden confirmar reservas pendientes.']]);
            }
            if ($tour->cupos < $reserva->personas) {
                throw ValidationException::withMessages(['personas' => ['No hay cupos suficientes.']]);
            }

            $extras = $reserva->servicios->sum(fn ($s) => $s->pivot->cantidad * $s->pivot->precio_unitario);

            $tour->decrement('cupos', $reserva->personas);
            $reserva->update([
                'estado' => 'confirmada',
                'total' => $tour->precio * $reserva->personas + $extras,
            ]);

            return $reserva->load(['tour', 'servicios']);
        });
    }
}
