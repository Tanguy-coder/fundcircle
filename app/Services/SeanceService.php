<?php

namespace App\Services;

use App\Models\Seance;

class SeanceService
{
    public function getActiveSeancesWithActiveCycles()
    {
        return Seance::with('cycle')
            ->where('is_active', true)
            ->whereHas('cycle', fn($q) => $q->where('is_active', true))
            ->get();
    }

    public function getAllSeances()
    {
        return Seance::all();
    }

    public function createSeance(array $data): Seance
    {
        return Seance::create($data);
    }

    public function updateSeance(Seance $seance, array $data): Seance
    {
        $seance->update($data);
        return $seance;
    }

    public function deleteSeance(Seance $seance): void
    {
        $seance->delete();
    }
}
