<?php

namespace App\Gateway;

use App\Models\Permission;
use Illuminate\Database\Eloquent\Collection;

interface PermissionRepositoryInterface
{
    public function getAll(): Collection;
    public function getById(int $id): ?Permission;
    public function save(array $data): Permission;
    public function update(int $id, array $data): Permission;
    public function delete(int $id): bool;
    public function getByIdWithRoles(int $id): ?Permission;
    public function getByIdWithPermissionRoles(int $id): ?Permission;
    public function getByIdWithAllRelations(int $id): ?Permission;
}