<?php

namespace App\Policies;

use App\Models\Collecte;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CollectePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('VIEW_COLLECTES');
    }

    public function create(User $user)
    {
        return $user->hasPermissionTo('INSERT_COLLECTES');
    }

    public function update(User $user, Collecte $collecte)
    {
        return $user->hasPermissionTo('UPDATE_COLLECTES');
    }

    public function delete(User $user, Collecte $collecte)
    {
        return $user->hasPermissionTo('DELETE_COLLECTES');
    }
}
