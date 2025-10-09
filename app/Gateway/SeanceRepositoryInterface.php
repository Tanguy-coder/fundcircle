<?php

namespace App\Gateway;

use App\Models\Seance;
use Illuminate\Database\Eloquent\Collection;

interface SeanceRepositoryInterface
{
    public function getAll(): Collection;
    public function getById(int $id): ?Seance;
    public function save(array $data): Seance;
    public function update(int $id, array $data): Seance;
    public function delete(int $id): bool;
    public function getByIdWithUser(int $id): ?Seance;
    public function getByIdWithCycle(int $id): ?Seance;
    public function getByIdWithCollectes(int $id): ?Seance;
    public function getByIdWithCollecteurProgs(int $id): ?Seance;
    public function getByIdWithAllRelations(int $id): ?Seance;
}