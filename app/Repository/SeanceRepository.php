<?php

namespace App\Repository;

use App\Gateway\SeanceRepositoryInterface;
use App\Models\Seance;
use Illuminate\Database\Eloquent\Collection;

class SeanceRepository implements SeanceRepositoryInterface
{
    protected Seance $model;

    public function __construct(Seance $model)
    {
        $this->model = $model;
    }

    public function getAll(): Collection
    {
        return $this->model->all();
    }

    public function getById(int $id): ?Seance
    {
        return $this->model->find($id);
    }

    public function save(array $data): Seance
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Seance
    {
        $seance = $this->model->findOrFail($id);
        $seance->update($data);
        return $seance;
    }

    public function delete(int $id): bool
    {
        return $this->model->findOrFail($id)->delete();
    }

    public function getByIdWithUser(int $id): ?Seance
    {
        return $this->model->with('user')->find($id);
    }

    public function getByIdWithCycle(int $id): ?Seance
    {
        return $this->model->with('cycle')->find($id);
    }

    public function getByIdWithCollectes(int $id): ?Seance
    {
        return $this->model->with('collectes')->find($id);
    }

    public function getByIdWithCollecteurProgs(int $id): ?Seance
    {
        return $this->model->with('collecteurProgs')->find($id);
    }

    public function getByIdWithAllRelations(int $id): ?Seance
    {
        return $this->model->with('user', 'cycle', 'collectes', 'collecteurProgs')->find($id);
    }
}