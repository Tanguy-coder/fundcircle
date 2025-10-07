<?php

namespace App\Services;

use App\Gateway\AdhesionRepositoryInterface;
use App\Models\Adhesion;

class AdhesionService
{
    /**
     * Create a new class instance.
     */
    protected AdhesionRepositoryInterface $repository;
    public function __construct(AdhesionRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllAdhesions()
    {
        return $this->repository->getAll();
    }

    public function show($id)
    {
        return $this->repository->getById($id);
    }

        return $this->repository->save($adhesion);
    }

    public function update($id, $adhesion)
    {
        return $this->repository->update($id, $adhesion);
    }

    public function delete($id)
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
