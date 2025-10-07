<?php

namespace App\Gateway;

use App\Models\CollecteurProg;
use Illuminate\Database\Eloquent\Collection;

interface CollecteurProgRepositoryInterface
{
    public function getAll(): Collection;
    public function getById(int $id): ?CollecteurProg;
    public function save(array $data): CollecteurProg;
    public function update(int $id, array $data): CollecteurProg;
    public function delete(int $id): bool;
    public function getByIdWithCollecteur(int $id): ?CollecteurProg;
    public function getByIdWithType(int $id): ?CollecteurProg;
    public function getByIdWithCycle(int $id): ?CollecteurProg;
    public function getByIdWithCollectes(int $id): ?CollecteurProg;
    public function getByIdWithAllRelations(int $id): ?CollecteurProg;
}