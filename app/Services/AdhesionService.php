<?php

namespace App\Services;

use App\Models\Adhesion;
use Illuminate\Database\Eloquent\Model;

class AdhesionService extends BaseService
{
    public function __construct(Adhesion $model)
    {
        $this->model = $model;
    }

    public function getAll()
    {
        return $this->model->with(['membre', 'cycle', 'type', 'user'])
            ->withSum('collectes', 'montant')
            ->get();
    }

    public function getActiveAdhesionsForCycleAndType(int $cycleId, int $typeId)
    {
        return $this->model->with(['membre', 'cycle', 'type'])
            ->where('cycle_id', $cycleId)
            ->where('type_id', $typeId)
            ->where('is_active', true)
            ->whereHas('membre', fn($q) => $q->where('is_active', true))
            ->get();
    }

    public function create(array $data)
    {
        
        return $this->model->create($data);
    }

    public function update(Model $model, array $data)
    {
        $model->update($data);
        return $model;
    }

    public function delete(Model $model)
    {
        $model->delete();
    }
}
