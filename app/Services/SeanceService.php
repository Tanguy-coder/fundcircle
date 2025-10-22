<?php

namespace App\Services;

use App\Models\Seance;
use Illuminate\Database\Eloquent\Model;

class SeanceService extends BaseService
{
    public function __construct(Seance $model)
    {
        $this->model = $model;
    }

    public function getActiveSeancesWithActiveCycles()
    {
        return $this->model->with('cycle')
            ->where('is_active', true)
            ->whereHas('cycle', fn($q) => $q->where('is_active', true))
            ->get();
    }

    public function getAllSeances()
    {
        return $this->model->all();
    }
}
