<?php

namespace App\Livewire\Pages\Roles;

use Livewire\Component;
use App\Models\Role;
use App\Services\RoleService;

class ViewRoles extends Component
{
    protected $roleService;

    public function boot(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    public function deleteRole($roleId)
    {
        $role = $this->roleService->getRoleById($roleId);
        if ($role) {
            $this->authorize('delete', $role);
            $this->roleService->deleteRole($role);
            session()->flash('success', 'Rôle supprimé avec succès.');
            $this->dispatch('datatableUpdated');
        } else {
            session()->flash('error', 'Rôle non trouvé.');
        }
        return redirect()->route('roles');
    }

    public function render()
    {
        $this->authorize('viewAny', Role::class);
        $roles = Role::with('permissions')->latest()->get();
        return view('livewire.pages.roles.view-roles',
        compact('roles'))
        ->layout('layouts.base', ['title' => 'Gestion des Rôles']);
    }
}