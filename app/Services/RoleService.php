<?php

namespace App\Services;
use App\Http\Requests\StoreRoleRequest;
use App\Models\Role;
use App\Models\PermissionRole;

class RoleService{

    public static function getRoles(){
        return Role::all();
    }

    /**
     * Create or update a role and sync its permissions.
     *
     * @param array $validatedData The array of validated data.
     * @return \App\Models\Role The created or updated role.
     */
    public static function createOrUpdateRole(array $validatedData)
    {
        $roleData = [
            'nom' => $validatedData['nom'],
            'description' => $validatedData['description'] ?? null,
        ];

        $permissionIds = $validatedData['permission_ids'] ?? [];

        // Use 'id' to find the role for update, or create a new one if 'id' is null.
        $role = Role::updateOrCreate(
            ['id' => $validatedData['id'] ?? null],
            $roleData
        );

        // Sync the permissions for the role.
        $role->permissions()->sync($permissionIds);

        return $role;
    }

}
