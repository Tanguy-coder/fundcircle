<?php

namespace App\Services;

use App\Models\Role;

class RoleService
{
    public function getAllRoles()
    {
        return Role::all();
    }

    public function getRoleById($roleId)
    {
        return Role::with('permissions')->find($roleId);
    }

    public function createRole(array $data)
    {
        $role = Role::create([
            'nom' => $data['nom'],
            'description' => $data['description'] ?? null,
        ]);
        $role->permissions()->sync($data['permission_ids'] ?? []);
        return $role;
    }

    public function updateRole(Role $role, array $data)
    {
        $role->update([
            'nom' => $data['nom'],
            'description' => $data['description'] ?? null,
        ]);
        $role->permissions()->sync($data['permission_ids'] ?? []);
        return $role;
    }

    public function deleteRole(Role $role)
    {
        $role->permissions()->detach(); // Detach permissions before deleting the role
        $role->delete();
    }
}