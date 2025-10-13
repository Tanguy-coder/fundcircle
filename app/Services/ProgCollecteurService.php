<?php

namespace App\Services;

use App\Models\CollecteurProg;

class ProgCollecteurService
{
    public function getAll()
    {
        return CollecteurProg::with(['collecteur', 'type', 'cycle', 'user'])->get();
    }

    public function getFilteredCollecteurProgs(int $cycleId, int $typeId)
    {
        return CollecteurProg::with('collecteur')
            ->where('cycle_id', $cycleId)
            ->where('type_id', $typeId)
            ->get();
    }

    public function create(array $data)
    {
        return CollecteurProg::create($data);
    }

    public function update(CollecteurProg $prog, array $data)
    {
        $prog->update($data);
        return $prog;
    }

    public function delete(CollecteurProg $prog)
    {
        $prog->delete();
    }
}
