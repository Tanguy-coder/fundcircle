<?php

namespace App\Services;

use App\Models\Restitution;
use Illuminate\Database\Eloquent\Model;

class RestitutionService extends BaseService
{
    public function __construct(Restitution $model)
    {
        $this->model = $model;
    }

    public function getAll()
    {
        return $this->model->with(['adhesion.membre', 'user'])->get();
    }

    public function create(array $data)
    {
        $adhesion = \App\Models\Adhesion::find($data['adhesion_id']);
        $data['membre_id'] = $adhesion->membre_id;
        return parent::create($data);
    }
}
