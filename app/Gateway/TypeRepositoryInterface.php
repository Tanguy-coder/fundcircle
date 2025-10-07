<?php

namespace App\Gateway;

use App\Models\Type;
use Illuminate\Database\Eloquent\Collection;

interface TypeRepositoryInterface
{
    public function getAll(): Collection;
    public function getById(int $id): ?Type;
    public function save(array $data): Type;
    public function update(int $id, array $data): Type;
    public function delete(int $id): bool;
    public function getByIdWithMembres(int $id): ?Type;
    public function getByIdWithAdhesions(int $id): ?Type;
    public function getByIdWithCollecteurProgs(int $id): ?Type;
    public function getByIdWithAllRelations(int $id): ?Type;
}