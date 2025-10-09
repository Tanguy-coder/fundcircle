<?php

namespace App\Livewire\Pages\Roles;

use App\Services\RoleService;
use Illuminate\Validation\Rule;
use Livewire\Component;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Collection;

class StoreRoles extends Component
{
    public bool $isEditMode = false;

    public ?Role $role = null;
    public string $nom = '';
    public string $description = '';
    public array $selectedPermissions = [];

    public string $searchTerm = '';
    public bool $selectAll = false;
    public ?int $id = null;

    protected RoleService $roleService;

    public function boot(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    public function mount($id = null)
    {
        $this->id = $id;
        if ($this->id) {
            $this->role = Role::findOrFail($this->id);
            $this->isEditMode = true;
            $this->nom = $this->role->nom;
            $this->description = $this->role->description;
            $this->selectedPermissions = $this->role->permissions->pluck('id')->map(fn ($id) => (string) $id)->toArray();
            $this->authorize('update', $this->role);
        } else {
            $this->authorize('create', Role::class);
        }
    }

    public function backtoList()
    {
        return $this->redirectRoute('roles', navigate: true);
    }

    public function updatedSelectedPermissions()
    {
        $this->updateSelectAllState();
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedPermissions = $this->filteredPermissions->pluck('id')->map(fn ($id) => (string) $id)->toArray();
        } else {
            $this->selectedPermissions = [];
        }
    }

    public function saveRole()
    {
        if ($this->isEditMode) {
            $this->authorize('update', $this->role);
        } else {
            $this->authorize('create', Role::class);
        }

        $rules = [
            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'nom')->ignore($this->role?->id),
            ],
            'description' => 'nullable|string|max:255',
            'selectedPermissions' => 'present|array',
            'selectedPermissions.*' => 'exists:permissions,id',
        ];

        $validatedData = $this->validate($rules);

        $serviceData = [
            'nom' => $validatedData['nom'],
            'description' => $validatedData['description'],
            'permission_ids' => $validatedData['selectedPermissions'],
        ];

        if ($this->isEditMode) {
            $this->roleService->updateRole($this->role, $serviceData);
            session()->flash('alert-success', 'Le rôle ' . $serviceData['nom'] . ' a été mis à jour avec succès');
        } else {
            $this->roleService->createRole($serviceData);
            session()->flash('alert-success', 'Le rôle ' . $serviceData['nom'] . ' a été créé avec succès');
        }

        return $this->redirectRoute('roles', navigate: true);
    }

    public function getFilteredPermissionsProperty(): Collection
    {
        if (empty($this->searchTerm)) {
            return Permission::all();
        }

        return Permission::where('nom', 'like', '%' . $this->searchTerm . '%')
                         ->orWhere('description', 'like', '%' . $this->searchTerm . '%')
                         ->get();
    }

    private function updateSelectAllState()
    {
        $filteredIds = $this->filteredPermissions->pluck('id')->map(fn ($id) => (string) $id);
        if ($filteredIds->isEmpty()) {
            $this->selectAll = false;
            return;
        }
        $selectedIds = collect($this->selectedPermissions);
        $this->selectAll = !$filteredIds->diff($selectedIds)->count();
    }

    public function render()
    {
        $this->updateSelectAllState();
        return view('livewire.pages.roles.store-roles')->layout('layouts.base', ['title' => 'Gestion des Rôles']);
    }
}