<?php

namespace App\Policies;

use App\Models\Reserva;
use App\Models\User;


class ReservaPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    } // el controlador filtra por dueño

    public function view(User $user, Reserva $reserva): bool
    {
        return $user->can('reservas.manage-all') || $reserva->user_id === $user->id;
    }

    public function update(User $user, Reserva $reserva): bool
    {
        return $this->view($user, $reserva);
    }
    public function delete(User $user, Reserva $reserva): bool
    {
        return $this->view($user, $reserva);
    }
    public function confirmar(User $user, Reserva $reserva): bool
    {
        return $user->can('reservas.manage-all');
    }
}
