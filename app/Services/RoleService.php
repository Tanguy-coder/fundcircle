<?php

namespace App\Services;

use App\Gateway\RoleRepositoryInterface;
use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;

class RoleService
{
    protected RoleRepositoryInterface $repository;

    public function __construct(RoleRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllRoles(): Collection
    {
        return $this->repository->getAll();
    }

    public function getRoleById(int $id): ?Role
    {
        return $this->repository->getById($id);
    }

    public function createRole(array $data): Role
    {
        return $this->repository->save($data);
    }

    public function updateRole(int $id, array $data): Role
    {
        return $this->repository->update($id, $data);
    }

    public function deleteRole(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getRoleWithPermissions(int $id): ?Role
    {
        return $this->repository->getByIdWithPermissions($id);
    }
}
