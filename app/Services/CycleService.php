<?php

namespace App\Services;

use App\Models\Cycle;
use Illuminate\Database\Eloquent\Model;

class CycleService extends BaseService
{
    public function __construct(Cycle $model)
    {
        $this->model = $model;
    }

    public function getAllCycles()
    {
        return $this->model->with('user')->get();
    }

    public function getCycleById($cycleId)
    {
        return $this->model->with('user')->find($cycleId);
    }
}
