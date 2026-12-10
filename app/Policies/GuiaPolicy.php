<?php

namespace App\Policies;

use App\Models\Guia;
use App\Models\User;

class GuiaPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Guia $guia): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->can('guias.manage');
    }

    public function update(User $user, Guia $guia): bool
    {
        return $user->can('guias.manage');
    }

    public function delete(User $user, Guia $guia): bool
    {
        return $user->can('guias.manage');
    }

    public function restore(User $user, Guia $guia): bool
    {
        return $user->can('guias.manage');
    }

    public function forceDelete(User $user, Guia $guia): bool
    {
        return $user->can('guias.manage');
    }
}