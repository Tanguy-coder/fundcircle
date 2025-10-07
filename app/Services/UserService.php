<?php

namespace App\Services;

use App\Gateway\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserService
{
    protected UserRepositoryInterface $repository;

    public function __construct(UserRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function createOrUpdateUser(array $data): User
    {
        if (isset($data['id'])) {
            $user = $this->repository->getById($data['id']);
            if (!$user) {
                throw new \Exception("User not found."); // Or a more specific exception
            }
        } else {
            $user = new User(); // Temporary User instance for initial data population
        }

        $userData = [
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'username' => $data['username'],
            'email' => $data['email'],
            'telephone1' => $data['telephone1'],
            'telephone2' => $data['telephone2'],
            'adresse' => $data['adresse'],
            'is_active' => $data['is_active'] ?? false, // Assuming default false if not provided
            'membres_id' => $data['membres_id'] ?? null, // Assuming nullable
        ];

        if (isset($data['password']) && !empty($data['password'])) {
            $userData['password'] = Hash::make($data['password']);
        }

        if (isset($data['id'])) {
            $user = $this->repository->update($data['id'], $userData);
        } else {
            $user = $this->repository->save($userData);
        }

        if (isset($data['role_ids'])) {
            $user->roles()->sync($data['role_ids']);
        }

        return $user;
    }

    public function deleteUser(int $userId): bool
    {
        return $this->repository->delete($userId);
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