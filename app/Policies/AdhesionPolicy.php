<?php

namespace App\Policies;

use App\Models\Adhesion;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AdhesionPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('VIEW_ADHESIONS');
    }

    public function create(User $user)
    {
        return $user->hasPermissionTo('INSERT_ADHESIONS');
    }

    public function update(User $user, Adhesion $adhesion)
    {
        return $user->hasPermissionTo('UPDATE_ADHESIONS');
    }

    public function delete(User $user, Adhesion $adhesion)
    {
        return $user->hasPermissionTo('DELETE_ADHESIONS');
    }
}
