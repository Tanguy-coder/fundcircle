<?php

namespace App\Gateway;

use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;

interface RoleRepositoryInterface
{
    public function getAll(): Collection;
    public function getById(int $id): ?Role;
    public function save(array $data): Role;
    public function update(int $id, array $data): Role;
    public function delete(int $id): bool;
    public function getByIdWithPermissions(int $id): ?Role;
}