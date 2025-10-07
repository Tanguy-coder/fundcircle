<?php

namespace App\Repository;

use App\Gateway\CycleRepositoryInterface;
use App\Models\Cycle;
use Illuminate\Database\Eloquent\Collection;

class CycleRepository implements CycleRepositoryInterface
{
    protected Cycle $model;

    public function __construct(Cycle $model)
    {
        $this->model = $model;
    }

    public function getAll(): Collection
    {
        return $this->model->all();
    }

    public function getById(int $id): ?Cycle
    {
        return $this->model->find($id);
    }

    public function save(array $data): Cycle
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Cycle
    {
        $cycle = $this->model->findOrFail($id);
        $cycle->update($data);
        return $cycle;
    }

    public function delete(int $id): bool
    {
        return $this->model->findOrFail($id)->delete();
    }

    public function getByIdWithUser(int $id): ?Cycle
    {
        return $this->model->with('user')->find($id);
    }

    public function getByIdWithAdhesions(int $id): ?Cycle
    {
        return $this->model->with('adhesions')->find($id);
    }

    public function getByIdWithCollecteurProgs(int $id): ?Cycle
    {
        return $this->model->with('collecteurProgs')->find($id);
    }

    public function getByIdWithSeances(int $id): ?Cycle
    {
        return $this->model->with('seances')->find($id);
    }

    public function getByIdWithCollectes(int $id): ?Cycle
    {
        return $this->model->with('collectes')->find($id);
    }

    public function getByIdWithAllRelations(int $id): ?Cycle
    {
        return $this->model->with('user', 'adhesions', 'collecteurProgs', 'seances', 'collectes')->find($id);
    }
}