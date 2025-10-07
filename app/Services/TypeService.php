<?php

namespace App\Services;

use App\Gateway\TypeRepositoryInterface;
use App\Models\Type;
use Illuminate\Database\Eloquent\Collection;

class TypeService
{
    protected TypeRepositoryInterface $repository;

    public function __construct(TypeRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllTypes(): Collection
    {
        return $this->repository->getAll();
    }

    public function getTypeById(int $id): ?Type
    {
        return $this->repository->getById($id);
    }

    public function createType(array $data): Type
    {
        return $this->repository->save($data);
    }

    public function updateType(int $id, array $data): Type
    {
        return $this->repository->update($id, $data);
    }

    public function deleteType(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getTypeWithMembres(int $id): ?Type
    {
        return $this->repository->getByIdWithMembres($id);
    }

    public function getTypeWithAdhesions(int $id): ?Type
    {
        return $this->repository->getByIdWithAdhesions($id);
    }

    public function getTypeWithCollecteurProgs(int $id): ?Type
    {
        return $this->repository->getByIdWithCollecteurProgs($id);
    }

    public function getTypeWithAllRelations(int $id): ?Type
    {
        return $this->repository->getByIdWithAllRelations($id);
    }
}