<?php

namespace App\Repository;

use App\Gateway\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;

class UserRepository implements UserRepositoryInterface
{
    protected User $model;

    public function __construct(User $model)
    {
        $this->model = $model;
    }

    public function getAll(): Collection
    {
        return $this->model->all();
    }

    public function getById(int $id): ?User
    {
        return $this->model->find($id);
    }

    public function save(array $data): User
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        $user = $this->model->create($data);
        if (isset($data['role_ids'])) {
            $user->roles()->sync($data['role_ids']);
        }
        return $user;
    }

    public function update(int $id, array $data): User
    {
        $user = $this->model->findOrFail($id);
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $user->update($data);
        if (isset($data['role_ids'])) {
            $user->roles()->sync($data['role_ids']);
        }
        return $user;
    }

    public function delete(int $id): bool
    {
        $user = $this->model->findOrFail($id);
        $user->roles()->detach();
        return $user->delete();
    }

    public function getByIdWithRoles(int $id): ?User
    {
        return $this->model->with('roles')->find($id);
    }

    public function getByIdWithMembre(int $id): ?User
    {
        return $this->model->with('membre')->find($id);
    }

    public function getByIdWithRolesAndMembre(int $id): ?User
    {
        return $this->model->with('roles', 'membre')->find($id);
    }
}
