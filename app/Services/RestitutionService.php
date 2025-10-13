<?php

namespace App\Services;

use App\Models\Restitution;

class RestitutionService
{
    public function getAll()
    {
        return Restitution::with(['adhesion.membre', 'user'])->get();
    }

    public function create(array $data)
    {
        return Restitution::create($data);
    }

    public function update(Restitution $restitution, array $data)
    {
        $restitution->update($data);
        return $restitution;
    }

    public function delete(Restitution $restitution)
    {
        $restitution->delete();
    }
}
