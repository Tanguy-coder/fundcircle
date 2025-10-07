<?php

namespace App\Repository;

use App\Gateway\CollecteurRepositoryInterface;
use App\Models\Collecteur;
use Illuminate\Database\Eloquent\Collection;

class CollecteurRepository implements CollecteurRepositoryInterface
{
    protected Collecteur $model;

    public function __construct(Collecteur $model)
    {
        $this->model = $model;
    }

    public function getAll(): Collection
    {
        return $this->model->all();
    }

    public function getById(int $id): ?Collecteur
    {
        return $this->model->find($id);
    }

    public function save(array $data): Collecteur
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Collecteur
    {
        $collecteur = $this->model->findOrFail($id);
        $collecteur->update($data);
        return $collecteur;
    }

    public function delete(int $id): bool
    {
        return $this->model->findOrFail($id)->delete();
    }

    public function getByIdWithUser(int $id): ?Collecteur
    {
        return $this->model->with('user')->find($id);
    }

    public function getByIdWithCollecteurProgs(int $id): ?Collecteur
    {
        return $this->model->with('collecteurProgs')->find($id);
    }

    public function getByIdWithCollectes(int $id): ?Collecteur
    {
        return $this->model->with('collectes')->find($id);
    }

    public function getByIdWithAllRelations(int $id): ?Collecteur
    {
        return $this->model->with('user', 'collecteurProgs', 'collectes')->find($id);
    }
}