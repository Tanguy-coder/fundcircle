<?php

namespace App\Policies;

use App\Models\Seance;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SeancePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('VIEW_SEANCES');
    }

    public function create(User $user)
    {
        return $user->hasPermissionTo('INSERT_SEANCES');
    }

    public function update(User $user, Seance $seance)
    {
        return $user->hasPermissionTo('UPDATE_SEANCES');
    }

    public function delete(User $user, Seance $seance)
    {
        return $user->hasPermissionTo('DELETE_SEANCES');
    }
}
