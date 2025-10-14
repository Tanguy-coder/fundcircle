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
        $adhesion = \App\Models\Adhesion::find($data['adhesion_id']);
        $data['membre_id'] = $adhesion->membre_id;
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
