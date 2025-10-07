<?php

namespace App\Gateway;

use App\Models\Membre;
use Illuminate\Database\Eloquent\Collection;

interface MembreRepositoryInterface
{
    public function getAll(): Collection;
    public function getById(int $id): ?Membre;
    public function save(array $data): Membre;
    public function update(int $id, array $data): Membre;
    public function delete(int $id): bool;
    public function getByIdWithUser(int $id): ?Membre;
    public function getByIdWithType(int $id): ?Membre;
    public function getByIdWithAdhesions(int $id): ?Membre;
    public function getByIdWithRestitutions(int $id): ?Membre;
    public function getByIdWithCollectes(int $id): ?Membre;
    public function getByIdWithTuteur(int $id): ?Membre;
    public function getByIdWithAllRelations(int $id): ?Membre;
}