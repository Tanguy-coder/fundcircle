<?php

namespace App\Services;

use App\Gateway\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserService
{
    protected UserRepositoryInterface $repository;

    public function __construct(UserRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllUsers(): Collection
    {
        return $this->repository->getAll();
    }

    public function getUserById(int $id): ?User
    {
        return $this->repository->getById($id);
    }

    public function createUser(array $data): User
    {
        return $this->repository->save($data);
    }

    public function updateUser(int $id, array $data): User
    {
        return $this->repository->update($id, $data);
    }

    public function deleteUser(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getUserWithRoles(int $id): ?User
    {
        return $this->repository->getByIdWithRoles($id);
    }

    public function getUserWithMembre(int $id): ?User
    {
        return $this->repository->getByIdWithMembre($id);
    }

    public function getUserWithRolesAndMembre(int $id): ?User
    {
        return $this->repository->getByIdWithRolesAndMembre($id);
    }
}