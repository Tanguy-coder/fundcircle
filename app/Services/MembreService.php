<?php

namespace App\Services;

use App\Gateway\MembreRepositoryInterface;
use App\Models\Membre;
use Illuminate\Database\Eloquent\Collection;

class MembreService
{
    protected MembreRepositoryInterface $repository;

    public function __construct(MembreRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllMembres(): Collection
    {
        return $this->repository->getAll();
    }

    public function getMembreById(int $id): ?Membre
    {
        return $this->repository->getById($id);
    }

    public function createMembre(array $data): Membre
    {
        return $this->repository->save($data);
    }

    public function updateMembre(int $id, array $data): Membre
    {
        return $this->repository->update($id, $data);
    }

    public function deleteMembre(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getMembreWithUser(int $id): ?Membre
    {
        return $this->repository->getByIdWithUser($id);
    }

    public function getMembreWithType(int $id): ?Membre
    {
        return $this->repository->getByIdWithType($id);
    }

    public function getMembreWithAdhesions(int $id): ?Membre
    {
        return $this->repository->getByIdWithAdhesions($id);
    }

    public function getMembreWithRestitutions(int $id): ?Membre
    {
        return $this->repository->getByIdWithRestitutions($id);
    }

    public function getMembreWithCollectes(int $id): ?Membre
    {
        return $this->repository->getByIdWithCollectes($id);
    }

    public function getMembreWithTuteur(int $id): ?Membre
    {
        return $this->repository->getByIdWithTuteur($id);
    }

    public function getMembreWithAllRelations(int $id): ?Membre
    {
        return $this->repository->getByIdWithAllRelations($id);
    }
}