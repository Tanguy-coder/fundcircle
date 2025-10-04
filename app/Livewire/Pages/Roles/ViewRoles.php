<?php

namespace App\Livewire\Pages\Roles;

use Livewire\Component;
use App\Models\Role;

class ViewRoles extends Component
{
    public function render()
    {
        $roles = Role::all();
        return view('livewire.pages.roles.view-roles',
        compact('roles'))
        ->layout('layouts.base', ['title' => 'Liste des Roles']);
    }
}
