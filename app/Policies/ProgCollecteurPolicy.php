<?php

namespace App\Policies;

use App\Models\CollecteurProg;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProgCollecteurPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('VIEW_COLLECTEUR_PROGS');
    }

    public function create(User $user)
    {
        return $user->hasPermissionTo('INSERT_COLLECTEUR_PROGS');
    }

    public function update(User $user, CollecteurProg $prog)
    {
        return $user->hasPermissionTo('UPDATE_COLLECTEUR_PROGS');
    }

    public function delete(User $user, CollecteurProg $prog)
    {
        return $user->hasPermissionTo('DELETE_COLLECTEUR_PROGS');
    }
}
