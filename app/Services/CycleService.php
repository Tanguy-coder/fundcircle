<?php

namespace App\Services;

use App\Models\Cycle;

class CycleService
{
    public function getAllCycles()
    {
        return Cycle::with('user')->get();
    }

    public function getCycleById($cycleId)
    {
        return Cycle::with('user')->find($cycleId);
    }

    public function createCycle(array $data)
    {
        return Cycle::create($data);
    }

    public function updateCycle(Cycle $cycle, array $data)
    {
        $cycle->update($data);
        return $cycle;
    }

    public function deleteCycle(Cycle $cycle)
    {
        $cycle->delete();
    }
}
