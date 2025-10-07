<?php

namespace App\Repository;

use App\Gateway\TypeRepositoryInterface;
use App\Models\Type;
use Illuminate\Database\Eloquent\Collection;

class TypeRepository implements TypeRepositoryInterface
{
    protected Type $model;

    public function __construct(Type $model)
    {
        $this->model = $model;
    }

    public function getAll(): Collection
    {
        return $this->model->all();
    }

    public function getById(int $id): ?Type
    {
        return $this->model->find($id);
    }

    public function save(array $data): Type
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Type
    {
        $type = $this->model->findOrFail($id);
        $type->update($data);
        return $type;
    }

    public function delete(int $id): bool
    {
        return $this->model->findOrFail($id)->delete();
    }

    public function getByIdWithMembres(int $id): ?Type
    {
        return $this->model->with('membres')->find($id);
    }

    public function getByIdWithAdhesions(int $id): ?Type
    {
        return $this->model->with('adhesions')->find($id);
    }

    public function getByIdWithCollecteurProgs(int $id): ?Type
    {
        return $this->model->with('collecteurProgs')->find($id);
    }

    public function getByIdWithAllRelations(int $id): ?Type
    {
        return $this->model->with('membres', 'adhesions', 'collecteurProgs')->find($id);
    }
}
