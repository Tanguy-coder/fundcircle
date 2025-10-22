<?php

namespace App\Services;

use App\Models\CollecteurProg;
use Illuminate\Database\Eloquent\Model;

class ProgCollecteurService extends BaseService
{
    public function __construct(CollecteurProg $model)
    {
        $this->model = $model;
    }

    public function getAll()
    {
        return $this->model->with(['collecteur', 'type', 'cycle', 'user'])->get();
    }

    public function getFilteredCollecteurProgs(int $cycleId, int $typeId)
    {
        return $this->model->with('collecteur')
            ->where('cycle_id', $cycleId)
            ->where('type_id', $typeId)
            ->get();
    }
}
