<?php

namespace App\Services;

use App\Models\Type;

class TypeService
{
    public function getAllTypes()
    {
        return Type::query()->get();
    }

    public function getActiveTypes()
    {
        return Type::where('is_active', true)->get();
    }

    public function getTypeById($typeId)
    {
        return Type::query()->find($typeId);
    }

    public function createType(array $data)
    {
        return Type::create($data);
    }

    public function updateType(Type $type, array $data)
    {
        $type->update($data);
        return $type;
    }

    public function deleteType(Type $type)
    {
        $type->delete();
    }
}
