<?php

namespace App\Repository;

use App\Gateway\CollecteurProgRepositoryInterface;
use App\Models\CollecteurProg;
use Illuminate\Database\Eloquent\Collection;

class CollecteurProgRepository implements CollecteurProgRepositoryInterface
{
    protected CollecteurProg $model;

    public function __construct(CollecteurProg $model)
    {
        $this->model = $model;
    }

    public function getAll(): Collection
    {
        return $this->model->all();
    }

    public function getById(int $id): ?CollecteurProg
    {
        return $this->model->find($id);
    }

    public function save(array $data): CollecteurProg
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): CollecteurProg
    {
        $collecteurProg = $this->model->findOrFail($id);
        $collecteurProg->update($data);
        return $collecteurProg;
    }

    public function delete(int $id): bool
    {
        return $this->model->findOrFail($id)->delete();
    }

    public function getByIdWithCollecteur(int $id): ?CollecteurProg
    {
        return $this->model->with('collecteur')->find($id);
    }

    public function getByIdWithType(int $id): ?CollecteurProg
    {
        return $this->model->with('type')->find($id);
    }

    public function getByIdWithCycle(int $id): ?CollecteurProg
    {
        return $this->model->with('cycle')->find($id);
    }

    public function getByIdWithCollectes(int $id): ?CollecteurProg
    {
        return $this->model->with('collectes')->find($id);
    }

    public function getByIdWithAllRelations(int $id): ?CollecteurProg
    {
        return $this->model->with('collecteur', 'type', 'cycle', 'collectes')->find($id);
    }
}