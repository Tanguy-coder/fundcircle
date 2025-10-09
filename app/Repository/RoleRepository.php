<?php

namespace App\Repository;

use App\Gateway\RoleRepositoryInterface;
use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;

class RoleRepository implements RoleRepositoryInterface
{
    protected Role $model;

    public function __construct(Role $model)
    {
        $this->model = $model;
    }

    public function getAll(): Collection
    {
        return $this->model->all();
    }

    public function getById(int $id): ?Role
    {
        return $this->model->find($id);
    }

    public function save(array $data): Role
    {
        $role = $this->model->create($data);
        if (isset($data['permission_ids'])) {
            $role->permissions()->sync($data['permission_ids']);
        }
        return $role;
    }

    public function update(int $id, array $data): Role
    {
        $role = $this->model->findOrFail($id);
        $role->update($data);
        if (isset($data['permission_ids'])) {
            $role->permissions()->sync($data['permission_ids']);
        }
        return $role;
    }

    public function delete(int $id): bool
    {
        $role = $this->model->findOrFail($id);
        $role->permissions()->detach();
        return $role->delete();
    }

    public function getByIdWithPermissions(int $id): ?Role
    {
        return $this->model->with('permissions')->find($id);
    }
}
