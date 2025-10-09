<?php

namespace App\Gateway;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface UserRepositoryInterface
{
    public function getAll(): Collection;
    public function getById(int $id): ?User;
    public function save(array $data): User;
    public function update(int $id, array $data): User;
    public function delete(int $id): bool;
    public function getByIdWithRoles(int $id): ?User;
    public function getByIdWithMembre(int $id): ?User;
    public function getByIdWithRolesAndMembre(int $id): ?User;
}