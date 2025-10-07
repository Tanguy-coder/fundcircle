<?php

namespace App\Repository;

use App\Gateway\AdhesionRepositoryInterface;
use App\Models\Adhesion;
use phpDocumentor\Reflection\Types\Collection;


class AdhesionRepository implements AdhesionRepositoryInterface
{
    protected $model;
    public function __construct(Adhesion $model)
    {
        $this->model = $model;
    }
    public function getAll()
    {
        return $this->model->all();
    }

    public function getById($id)
    {
        return $this->model->findOrFail($id);
    }

    public function save(array $data): Adhesion
    {
        return $this->model->create($data);
    }

    public function delete($id)
    {
        return $this->model->findOrFail($id)->delete();
    }

    public function getByIdWithMembre(int $id): ?Adhesion
    {
        return $this->model->with('membre')->find($id);
    }

    public function getByIdWithType(int $id): ?Adhesion
    {
        return $this->model->with('type')->find($id);
    }

    public function getByIdWithCycle(int $id): ?Adhesion
    {
        return $this->model->with('cycle')->find($id);
    }

    public function getByIdWithUser(int $id): ?Adhesion
    {
        return $this->model->with('user')->find($id);
    }

    public function getByIdWithRestitutions(int $id): ?Adhesion
    {
        return $this->model->with('restitutions')->find($id);
    }

    public function getByIdWithCollectes(int $id): ?Adhesion
    {
        return $this->model->with('collectes')->find($id);
    }

    public function getByIdWithAllRelations(int $id): ?Adhesion
    {
        return $this->model->with('membre', 'type', 'cycle', 'user', 'restitutions', 'collectes')->find($id);
    }

    public function update($id, array $data)
    {
        // TODO: Implement update() method.
    }
}
