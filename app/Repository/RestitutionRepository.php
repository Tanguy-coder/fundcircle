<?php

namespace App\Repository;

use App\Gateway\RestitutionRepositoryInterface;
use App\Models\Restitution;
use Illuminate\Database\Eloquent\Collection;

class RestitutionRepository implements RestitutionRepositoryInterface
{
    protected Restitution $model;

    public function __construct(Restitution $model)
    {
        $this->model = $model;
    }

    public function getAll(): Collection
    {
        return $this->model->all();
    }

    public function getById(int $id): ?Restitution
    {
        return $this->model->find($id);
    }

    public function save(array $data): Restitution
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Restitution
    {
        $restitution = $this->model->findOrFail($id);
        $restitution->update($data);
        return $restitution;
    }

    public function delete(int $id): bool
    {
        return $this->model->findOrFail($id)->delete();
    }

    public function getByIdWithAdhesion(int $id): ?Restitution
    {
        return $this->model->with('adhesion')->find($id);
    }

    public function getByIdWithMembre(int $id): ?Restitution
    {
        return $this->model->with('membre')->find($id);
    }

    public function getByIdWithUser(int $id): ?Restitution
    {
        return $this->model->with('user')->find($id);
    }

    public function getByIdWithCollectes(int $id): ?Restitution
    {
        return $this->model->with('collectes')->find($id);
    }

    public function getByIdWithAllRelations(int $id): ?Restitution
    {
        return $this->model->with('adhesion', 'membre', 'user', 'collectes')->find($id);
    }
}