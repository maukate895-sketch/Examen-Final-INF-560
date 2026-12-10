<?php

namespace App\Policies;

use App\Models\Servicio;
use App\Models\User;

class ServicioPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Servicio $servicio): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->can('servicios.manage');
    }

    public function update(User $user, Servicio $servicio): bool
    {
        return $user->can('servicios.manage');
    }

    public function delete(User $user, Servicio $servicio): bool
    {
        return $user->can('servicios.manage');
    }

    public function restore(User $user, Servicio $servicio): bool
    {
        return $user->can('servicios.manage');
    }

    public function forceDelete(User $user, Servicio $servicio): bool
    {
        return $user->can('servicios.manage');
    }
}