<?php

namespace App\Gateway;

use App\Models\Cycle;
use Illuminate\Database\Eloquent\Collection;

interface CycleRepositoryInterface
{
    public function getAll(): Collection;
    public function getById(int $id): ?Cycle;
    public function save(array $data): Cycle;
    public function update(int $id, array $data): Cycle;
    public function delete(int $id): bool;
    public function getByIdWithUser(int $id): ?Cycle;
    public function getByIdWithAdhesions(int $id): ?Cycle;
    public function getByIdWithCollecteurProgs(int $id): ?Cycle;
    public function getByIdWithSeances(int $id): ?Cycle;
    public function getByIdWithCollectes(int $id): ?Cycle;
    public function getByIdWithAllRelations(int $id): ?Cycle;
}