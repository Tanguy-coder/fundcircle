<?php

namespace App\Services;

use App\Gateway\RestitutionRepositoryInterface;
use App\Models\Restitution;
use Illuminate\Database\Eloquent\Collection;

class RestitutionService
{
    protected RestitutionRepositoryInterface $repository;

    public function __construct(RestitutionRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllRestitutions(): Collection
    {
        return $this->repository->getAll();
    }

    public function getRestitutionById(int $id): ?Restitution
    {
        return $this->repository->getById($id);
    }

    public function createRestitution(array $data): Restitution
    {
        return $this->repository->save($data);
    }

    public function updateRestitution(int $id, array $data): Restitution
    {
        return $this->repository->update($id, $data);
    }

    public function deleteRestitution(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getRestitutionWithAdhesion(int $id): ?Restitution
    {
        return $this->repository->getByIdWithAdhesion($id);
    }

    public function getRestitutionWithMembre(int $id): ?Restitution
    {
        return $this->repository->getByIdWithMembre($id);
    }

    public function getRestitutionWithUser(int $id): ?Restitution
    {
        return $this->repository->getByIdWithUser($id);
    }

    public function getRestitutionWithCollectes(int $id): ?Restitution
    {
        return $this->repository->getByIdWithCollectes($id);
    }

    public function getRestitutionWithAllRelations(int $id): ?Restitution
    {
        return $this->repository->getByIdWithAllRelations($id);
    }
}