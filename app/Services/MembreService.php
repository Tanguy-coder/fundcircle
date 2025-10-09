<?php

namespace App\Services;

use App\Gateway\MembreRepositoryInterface;
use App\Models\Membre;

class MembreService
{
    protected $repository;
    public function __construct(MembreRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllMembres()
    {
        return $this->repository->getAll();
    }
    public function getMembreById(int $id)
    {
        return $this->repository->getById($id);
    }
    public function createMembre(array $data)
    {
        return $this->repository->save($data);
    }
    public function updateMembre(int $id, array $data)
    {
        return $this->repository->update($id, $data);
    }
    public function deleteMembre(int $id)
    {
        return $this->repository->delete($id);
    }

    public function getMembreWithCollecte(int $id)
    {
        return $this->repository->getByIdWithCollectes($id);
    }

    public function getMembreWithUser(int $id)
    {
        return $this->repository->getByIdWithUser($id);
    }

    public function getMembreWithType(int $id)
    {
        return $this->repository->getByIdWithType($id);
    }

    public function getMembreWithAdhesions(int $id)
    {
        return $this->repository->getByIdWithAdhesions($id);
    }

    public function getMembreWithRestitutions(int $id)
    {
        return $this->repository->getByIdWithRestitutions($id);
    }

    public function getMembreWithTuteur(int $id)
    {
        return $this->repository->getByIdWithTuteur($id);
    }

    public function getMembreWithAllRelations(int $id)
    {
        return $this->repository->getByIdWithAllRelations($id);
    }
}
