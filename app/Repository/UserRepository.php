<?php

namespace App\Repository;

use App\Gateway\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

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
        return $this->model->create($data);
    }

    public function update(int $id, array $data): User
    {
        $user = $this->model->findOrFail($id);
        $user->update($data);
        return $user;
    }

    public function delete(int $id): bool
    {
        return $this->model->findOrFail($id)->delete();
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