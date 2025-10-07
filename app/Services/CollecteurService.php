<?php

namespace App\Services;

use App\Gateway\CollecteurRepositoryInterface;
use App\Models\Collecteur;
use Illuminate\Database\Eloquent\Collection;

class CollecteurService
{
    protected CollecteurRepositoryInterface $repository;

    public function __construct(CollecteurRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllCollecteurs(): Collection
    {
        return $this->repository->getAll();
    }

    public function getCollecteurById(int $id): ?Collecteur
    {
        return $this->repository->getById($id);
    }

    public function createCollecteur(array $data): Collecteur
    {
        return $this->repository->save($data);
    }

    public function updateCollecteur(int $id, array $data): Collecteur
    {
        return $this->repository->update($id, $data);
    }

    public function deleteCollecteur(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getCollecteurWithUser(int $id): ?Collecteur
    {
        return $this->repository->getByIdWithUser($id);
    }

    public function getCollecteurWithCollecteurProgs(int $id): ?Collecteur
    {
        return $this->repository->getByIdWithCollecteurProgs($id);
    }

    public function getCollecteurWithCollectes(int $id): ?Collecteur
    {
        return $this->repository->getByIdWithCollectes($id);
    }

    public function getCollecteurWithAllRelations(int $id): ?Collecteur
    {
        return $this->repository->getByIdWithAllRelations($id);
    }
}