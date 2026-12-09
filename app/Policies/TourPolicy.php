<?php

namespace App\Policies;

use App\Models\Tour;
use App\Models\User;


class TourPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }
    public function view(User $user, Tour $tour): bool
    {
        return true;
    }
    public function create(User $user): bool
    {
        return $user->can('tours.manage');
    }
    public function update(User $user, Tour $tour): bool
    {
        return $user->can('tours.manage');
    }
    public function delete(User $user, Tour $tour): bool
    {
        return $user->can('tours.manage');
    }
}
