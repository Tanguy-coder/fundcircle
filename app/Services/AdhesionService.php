<?php

namespace App\Services;

use App\Models\Adhesion;

class AdhesionService
{
    public function getAll()
    {
        return Adhesion::with(['membre', 'cycle', 'type', 'user'])
            ->withSum('collectes', 'montant')
            ->get();
    }

    public function getActiveAdhesionsForCycleAndType(int $cycleId, int $typeId)
    {
        return Adhesion::with(['membre', 'cycle', 'type'])
            ->where('cycle_id', $cycleId)
            ->where('type_id', $typeId)
            ->where('is_active', true)
            ->whereHas('membre', fn($q) => $q->where('is_active', true))
            ->get();
    }

    public function create(array $data)
    {
        return Adhesion::create($data);
    }

    public function update(Adhesion $adhesion, array $data)
    {
        $adhesion->update($data);
        return $adhesion;
    }

    public function delete(Adhesion $adhesion)
    {
        $adhesion->delete();
    }
}
