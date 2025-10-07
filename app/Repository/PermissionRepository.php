<?php

namespace App\Repository;

use App\Gateway\PermissionRepositoryInterface;
use App\Models\Permission;
use Illuminate\Database\Eloquent\Collection;

class PermissionRepository implements PermissionRepositoryInterface
{
    protected Permission $model;

    public function __construct(Permission $model)
    {
        $this->model = $model;
    }

    public function getAll(): Collection
    {
        return $this->model->all();
    }

    public function getById(int $id): ?Permission
    {
        return $this->model->find($id);
    }

    public function save(array $data): Permission
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Permission
    {
        $permission = $this->model->findOrFail($id);
        $permission->update($data);
        return $permission;
    }

    public function delete(int $id): bool
    {
        return $this->model->findOrFail($id)->delete();
    }

    public function getByIdWithRoles(int $id): ?Permission
    {
        return $this->model->with('roles')->find($id);
    }

    public function getByIdWithPermissionRoles(int $id): ?Permission
    {
        return $this->model->with('permissionRoles')->find($id);
    }

    public function getByIdWithAllRelations(int $id): ?Permission
    {
        return $this->model->with('roles', 'permissionRoles')->find($id);
    }
}