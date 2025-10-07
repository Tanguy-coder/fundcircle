<?php

namespace App\Gateway;

use App\Models\Collecte;
use Illuminate\Database\Eloquent\Collection;

interface CollecteRepositoryInterface
{
    public function getAll(): Collection;
    public function getById(int $id): ?Collecte;
    public function save(array $data): Collecte;
    public function update(int $id, array $data): Collecte;
    public function delete(int $id): bool;
    public function getByIdWithAdhesion(int $id): ?Collecte;
    public function getByIdWithMembre(int $id): ?Collecte;
    public function getByIdWithCollecteur(int $id): ?Collecte;
    public function getByIdWithSeance(int $id): ?Collecte;
    public function getByIdWithUser(int $id): ?Collecte;
    public function getByIdWithRestitution(int $id): ?Collecte;
    public function getByIdWithAllRelations(int $id): ?Collecte;
}