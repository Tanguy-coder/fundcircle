<?php

namespace App\Gateway;

use App\Models\Restitution;
use Illuminate\Database\Eloquent\Collection;

interface RestitutionRepositoryInterface
{
    public function getAll(): Collection;
    public function getById(int $id): ?Restitution;
    public function save(array $data): Restitution;
    public function update(int $id, array $data): Restitution;
    public function delete(int $id): bool;
    public function getByIdWithAdhesion(int $id): ?Restitution;
    public function getByIdWithMembre(int $id): ?Restitution;
    public function getByIdWithUser(int $id): ?Restitution;
    public function getByIdWithCollectes(int $id): ?Restitution;
    public function getByIdWithAllRelations(int $id): ?Restitution;
}