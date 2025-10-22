<?php

namespace App\Services;

use App\Models\Type;
use Illuminate\Database\Eloquent\Model;

class TypeService extends BaseService
{
    public function __construct(Type $model)
    {
        $this->model = $model;
    }

    public function getAllTypes()
    {
        return $this->model->query()->get();
    }

    public function getActiveTypes()
    {
        return $this->model->where('is_active', true)->get();
    }

    public function getTypeById($typeId)
    {
        return $this->model->query()->find($typeId);
    }
}
