<?php

namespace App\Services;

use App\Gateway\CollecteRepositoryInterface;
use App\Models\Collecte;
use Illuminate\Database\Eloquent\Collection;

class CollecteService
{
    protected CollecteRepositoryInterface $repository;

    public function __construct(CollecteRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllCollectes(): Collection
    {
        return $this->repository->getAll();
    }

    public function getCollecteById(int $id): ?Collecte
    {
        return $this->repository->getById($id);
    }

    public function createCollecte(array $data): Collecte
    {
        return $this->repository->save($data);
    }

    public function updateCollecte(int $id, array $data): Collecte
    {
        return $this->repository->update($id, $data);
    }

    public function deleteCollecte(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getCollecteWithAdhesion(int $id): ?Collecte
    {
        return $this->repository->getByIdWithAdhesion($id);
    }

    public function getCollecteWithMembre(int $id): ?Collecte
    {
        return $this->repository->getByIdWithMembre($id);
    }

    public function getCollecteWithCollecteur(int $id): ?Collecte
    {
        return $this->repository->getByIdWithCollecteur($id);
    }

    public function getCollecteWithSeance(int $id): ?Collecte
    {
        return $this->repository->getByIdWithSeance($id);
    }

    public function getCollecteWithUser(int $id): ?Collecte
    {
        return $this->repository->getByIdWithUser($id);
    }

    public function getCollecteWithRestitution(int $id): ?Collecte
    {
        return $this->repository->getByIdWithRestitution($id);
    }

    public function getCollecteWithAllRelations(int $id): ?Collecte
    {
        return $this->repository->getByIdWithAllRelations($id);
    }
}