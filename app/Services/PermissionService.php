<?php

namespace App\Services;

use App\Gateway\PermissionRepositoryInterface;
use App\Models\Permission;
use Illuminate\Database\Eloquent\Collection;

class PermissionService
{
    protected PermissionRepositoryInterface $repository;

    public function __construct(PermissionRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllPermissions(): Collection
    {
        return $this->repository->getAll();
    }

    public function getPermissionById(int $id): ?Permission
    {
        return $this->repository->getById($id);
    }

    public function createPermission(array $data): Permission
    {
        return $this->repository->save($data);
    }

    public function updatePermission(int $id, array $data): Permission
    {
        return $this->repository->update($id, $data);
    }

    public function deletePermission(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getPermissionWithRoles(int $id): ?Permission
    {
        return $this->repository->getByIdWithRoles($id);
    }

    public function getPermissionWithPermissionRoles(int $id): ?Permission
    {
        return $this->repository->getByIdWithPermissionRoles($id);
    }

    public function getPermissionWithAllRelations(int $id): ?Permission
    {
        return $this->repository->getByIdWithAllRelations($id);
    }
}