<?php

namespace App\Services;

use App\Models\Membre;

class MembreService
{
    public function getAllMembres()
    {
        return Membre::with('user', 'type')->get();
    }

    public function getMembreById($membreId)
    {
        return Membre::with('user', 'type')->find($membreId);
    }

    public function createMembre(array $data)
    {
        if (isset($data['email']) && $data['email'] === '') {
            $data['email'] = null;
        }
        return Membre::create($data);
    }

    public function updateMembre(Membre $membre, array $data)
    {
        $membre->update($data);
        return $membre;
    }

    public function deleteMembre(Membre $membre)
    {
        $membre->delete();
    }
}
