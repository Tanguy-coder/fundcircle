<?php

namespace App\Policies;

use App\Models\Restitution;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RestitutionPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('VIEW_RESTITUTIONS');
    }

    public function create(User $user)
    {
        return $user->hasPermissionTo('INSERT_RESTITUTIONS');
    }

    public function update(User $user, Restitution $restitution)
    {
        return $user->hasPermissionTo('UPDATE_RESTITUTIONS');
    }

    public function delete(User $user, Restitution $restitution)
    {
        return $user->hasPermissionTo('DELETE_RESTITUTIONS');
    }
}
