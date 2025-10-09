<?php

namespace App\Services;

use App\Gateway\AdhesionRepositoryInterface;
use App\Models\Adhesion;
use Illuminate\Database\Eloquent\Collection;

class AdhesionService
{
    protected AdhesionRepositoryInterface $repository;

    public function __construct(AdhesionRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllAdhesions(): Collection
    {
        return $this->repository->getAll();
    }

    public function getAdhesionById(int $id): ?Adhesion
    {
        return $this->repository->getById($id);
    }

    public function createAdhesion(array $data): Adhesion
    {
        return $this->repository->save($data);
    }

    public function updateAdhesion(int $id, array $data): Adhesion
    {
        return $this->repository->update($id, $data);
    }

    public function deleteAdhesion(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getAdhesionWithMembre(int $id): ?Adhesion
    {
        return $this->repository->getByIdWithMembre($id);
    }

    public function getAdhesionWithType(int $id): ?Adhesion
    {
        return $this->repository->getByIdWithType($id);
    }

    public function getAdhesionWithCycle(int $id): ?Adhesion
    {
        return $this->repository->getByIdWithCycle($id);
    }

    public function getAdhesionWithUser(int $id): ?Adhesion
    {
        return $this->repository->getByIdWithUser($id);
    }

    public function getAdhesionWithRestitutions(int $id): ?Adhesion
    {
        return $this->repository->getByIdWithRestitutions($id);
    }

    public function getAdhesionWithCollectes(int $id): ?Adhesion
    {
        return $this->repository->getByIdWithCollectes($id);
    }

    public function getAdhesionWithAllRelations(int $id): ?Adhesion
    {
        return $this->repository->getByIdWithAllRelations($id);
    }
}