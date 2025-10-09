<?php

namespace App\Gateway;

use App\Models\Adhesion;

interface AdhesionRepositoryInterface
{
    public function getAll();
    public function getById($id);
    public function save(Array $data);
    public function update($id, Array $data);
    public function delete($id);
    public function getByIdWithMembre(int $id): ?Adhesion;
    public function getByIdWithType(int $id): ?Adhesion;
    public function getByIdWithCycle(int $id): ?Adhesion;
    public function getByIdWithUser(int $id): ?Adhesion;
    public function getByIdWithRestitutions(int $id): ?Adhesion;
    public function getByIdWithCollectes(int $id): ?Adhesion;
    public function getByIdWithAllRelations(int $id): ?Adhesion;
}
