<?php

namespace App\Services;

use App\Gateway\CycleRepositoryInterface;
use App\Models\Cycle;
use Illuminate\Database\Eloquent\Collection;

class CycleService
{
    protected CycleRepositoryInterface $repository;

    public function __construct(CycleRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllCycles(): Collection
    {
        return $this->repository->getAll();
    }

    public function getCycleById(int $id): ?Cycle
    {
        return $this->repository->getById($id);
    }

    public function createCycle(array $data): Cycle
    {
        return $this->repository->save($data);
    }

    public function updateCycle(int $id, array $data): Cycle
    {
        return $this->repository->update($id, $data);
    }

    public function deleteCycle(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getCycleWithUser(int $id): ?Cycle
    {
        return $this->repository->getByIdWithUser($id);
    }

    public function getCycleWithAdhesions(int $id): ?Cycle
    {
        return $this->repository->getByIdWithAdhesions($id);
    }

    public function getCycleWithCollecteurProgs(int $id): ?Cycle
    {
        return $this->repository->getByIdWithCollecteurProgs($id);
    }

    public function getCycleWithSeances(int $id): ?Cycle
    {
        return $this->repository->getByIdWithSeances($id);
    }

    public function getCycleWithCollectes(int $id): ?Cycle
    {
        return $this->repository->getByIdWithCollectes($id);
    }

    public function getCycleWithAllRelations(int $id): ?Cycle
    {
        return $this->repository->getByIdWithAllRelations($id);
    }
}