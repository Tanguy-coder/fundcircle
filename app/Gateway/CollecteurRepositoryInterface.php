<?php

namespace App\Gateway;

use App\Models\Collecteur;
use Illuminate\Database\Eloquent\Collection;

interface CollecteurRepositoryInterface
{
    public function getAll(): Collection;
    public function getById(int $id): ?Collecteur;
    public function save(array $data): Collecteur;
    public function update(int $id, array $data): Collecteur;
    public function delete(int $id): bool;
    public function getByIdWithUser(int $id): ?Collecteur;
    public function getByIdWithCollecteurProgs(int $id): ?Collecteur;
    public function getByIdWithCollectes(int $id): ?Collecteur;
    public function getByIdWithAllRelations(int $id): ?Collecteur;
}