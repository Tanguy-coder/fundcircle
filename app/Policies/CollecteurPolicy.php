<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Collecteur;
use Illuminate\Auth\Access\Response;

class CollecteurPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('VIEW_COLLECTEURS');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Collecteur $collecteur): bool
    {
        return $user->hasPermissionTo('VIEW_COLLECTEURS');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('INSERT_COLLECTEURS');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Collecteur $collecteur): bool
    {
        return $user->hasPermissionTo('UPDATE_COLLECTEURS');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Collecteur $collecteur): bool
    {
        return $user->hasPermissionTo('DELETE_COLLECTEURS');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Collecteur $collecteur): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Collecteur $collecteur): bool
    {
        return false;
    }
}
