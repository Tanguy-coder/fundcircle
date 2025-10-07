<?php

namespace App\Repository;

use App\Gateway\MembreRepositoryInterface;
use App\Models\Membre;
use Illuminate\Database\Eloquent\Collection;

class MembreRepository implements MembreRepositoryInterface
{
    protected Membre $model;

    public function __construct(Membre $model)
    {
        $this->model = $model;
    }

    public function getAll(): Collection
    {
        return $this->model->all();
    }

    public function getById(int $id): ?Membre
    {
        return $this->model->find($id);
    }

    public function save(array $data): Membre
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Membre
    {
        $membre = $this->model->findOrFail($id);
        $membre->update($data);
        return $membre;
    }

    public function delete(int $id): bool
    {
        return $this->model->findOrFail($id)->delete();
    }

    public function getByIdWithUser(int $id): ?Membre
    {
        return $this->model->with('user')->find($id);
    }

    public function getByIdWithType(int $id): ?Membre
    {
        return $this->model->with('type')->find($id);
    }

    public function getByIdWithAdhesions(int $id): ?Membre
    {
        return $this->model->with('adhesions')->find($id);
    }

    public function getByIdWithRestitutions(int $id): ?Membre
    {
        return $this->model->with('restitutions')->find($id);
    }

    public function getByIdWithCollectes(int $id): ?Membre
    {
        return $this->model->with('collectes')->find($id);
    }

    public function getByIdWithTuteur(int $id): ?Membre
    {
        return $this->model->with('tuteur')->find($id);
    }

    public function getByIdWithAllRelations(int $id): ?Membre
    {
        return $this->model->with('user', 'type', 'adhesions', 'restitutions', 'collectes', 'tuteur')->find($id);
    }
}