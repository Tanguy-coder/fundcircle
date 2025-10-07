<?php

namespace App\Services;

use App\Gateway\RoleRepositoryInterface;
use App\Http\Requests\StoreRoleRequest;
use App\Models\Role;
use App\Models\PermissionRole;
use Illuminate\Database\Eloquent\Collection;

class RoleService{

    protected RoleRepositoryInterface $repository;

    public function __construct(RoleRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getRoles(): Collection
    {
        return $this->repository->getAll();
    }

    /**
     * Create or update a role and sync its permissions.
     *
     * @param array $validatedData The array of validated data.
     */
    public function createOrUpdateRole(array $validatedData): Role
    {
        $roleData = [
            'nom' => $validatedData['nom'],
            'description' => $validatedData['description'] ?? null,
        ];

        $permissionIds = $validatedData['permission_ids'] ?? [];

        if (isset($validatedData['id'])) {
            $role = $this->repository->update($validatedData['id'], $roleData);
        } else {
            $role = $this->repository->save($roleData);
        }

        // Sync the permissions for the role.
        $role->permissions()->sync($permissionIds);

        return $role;
    }

    public function deleteRole(int $roleId): bool
    {
        return $this->repository->delete($roleId);
    }

}
