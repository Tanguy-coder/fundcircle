<?php

namespace App\Services;

use App\Gateway\CollecteurProgRepositoryInterface;
use App\Models\CollecteurProg;
use Illuminate\Database\Eloquent\Collection;

class CollecteurProgService
{
    protected CollecteurProgRepositoryInterface $repository;

    public function __construct(CollecteurProgRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllCollecteurProgs(): Collection
    {
        return $this->repository->getAll();
    }

    public function getCollecteurProgById(int $id): ?CollecteurProg
    {
        return $this->repository->getById($id);
    }

    public function createCollecteurProg(array $data): CollecteurProg
    {
        return $this->repository->save($data);
    }

    public function updateCollecteurProg(int $id, array $data): CollecteurProg
    {
        return $this->repository->update($id, $data);
    }

    public function deleteCollecteurProg(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getCollecteurProgWithCollecteur(int $id): ?CollecteurProg
    {
        return $this->repository->getByIdWithCollecteur($id);
    }

    public function getCollecteurProgWithType(int $id): ?CollecteurProg
    {
        return $this->repository->getByIdWithType($id);
    }

    public function getCollecteurProgWithCycle(int $id): ?CollecteurProg
    {
        return $this->repository->getByIdWithCycle($id);
    }

    public function getCollecteurProgWithCollectes(int $id): ?CollecteurProg
    {
        return $this->repository->getByIdWithCollectes($id);
    }

    public function getCollecteurProgWithAllRelations(int $id): ?CollecteurProg
    {
        return $this->repository->getByIdWithAllRelations($id);
    }
}