<?php

namespace App\Services;

use App\Gateway\SeanceRepositoryInterface;
use App\Models\Seance;
use Illuminate\Database\Eloquent\Collection;

class SeanceService
{
    protected SeanceRepositoryInterface $repository;

    public function __construct(SeanceRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllSeances(): Collection
    {
        return $this->repository->getAll();
    }

    public function getSeanceById(int $id): ?Seance
    {
        return $this->repository->getById($id);
    }

    public function createSeance(array $data): Seance
    {
        return $this->repository->save($data);
    }

    public function updateSeance(int $id, array $data): Seance
    {
        return $this->repository->update($id, $data);
    }

    public function deleteSeance(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getSeanceWithUser(int $id): ?Seance
    {
        return $this->repository->getByIdWithUser($id);
    }

    public function getSeanceWithCycle(int $id): ?Seance
    {
        return $this->repository->getByIdWithCycle($id);
    }

    public function getSeanceWithCollectes(int $id): ?Seance
    {
        return $this->repository->getByIdWithCollectes($id);
    }

    public function getSeanceWithCollecteurProgs(int $id): ?Seance
    {
        return $this->repository->getByIdWithCollecteurProgs($id);
    }

    public function getSeanceWithAllRelations(int $id): ?Seance
    {
        return $this->repository->getByIdWithAllRelations($id);
    }
}