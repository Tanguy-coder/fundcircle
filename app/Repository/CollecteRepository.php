<?php

namespace App\Repository;

use App\Gateway\CollecteRepositoryInterface;
use App\Models\Collecte;
use Illuminate\Database\Eloquent\Collection;

class CollecteRepository implements CollecteRepositoryInterface
{
    protected Collecte $model;

    public function __construct(Collecte $model)
    {
        $this->model = $model;
    }

    public function getAll(): Collection
    {
        return $this->model->all();
    }

    public function getById(int $id): ?Collecte
    {
        return $this->model->find($id);
    }

    public function save(array $data): Collecte
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Collecte
    {
        $collecte = $this->model->findOrFail($id);
        $collecte->update($data);
        return $collecte;
    }

    public function delete(int $id): bool
    {
        return $this->model->findOrFail($id)->delete();
    }

    public function getByIdWithAdhesion(int $id): ?Collecte
    {
        return $this->model->with('adhesion')->find($id);
    }

    public function getByIdWithMembre(int $id): ?Collecte
    {
        return $this->model->with('membre')->find($id);
    }

    public function getByIdWithCollecteur(int $id): ?Collecte
    {
        return $this->model->with('collecteur')->find($id);
    }

    public function getByIdWithSeance(int $id): ?Collecte
    {
        return $this->model->with('seance')->find($id);
    }

    public function getByIdWithUser(int $id): ?Collecte
    {
        return $this->model->with('user')->find($id);
    }

    public function getByIdWithRestitution(int $id): ?Collecte
    {
        return $this->model->with('restitution')->find($id);
    }

    public function getByIdWithAllRelations(int $id): ?Collecte
    {
        return $this->model->with('adhesion', 'membre', 'collecteur', 'seance', 'user', 'restitution')->find($id);
    }
}