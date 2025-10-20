<?php

namespace App\Services;

use App\Models\Collecteur;

class CollecteurService
{
    public function getAllCollecteurs()
    {
        return Collecteur::with('user')->get();
    }

    public function getCollecteurById($collecteurId)
    {
        return Collecteur::with('user')->find($collecteurId);
    }

    public function createCollecteur(array $data)
    {
        if (isset($data['nom'])) {
            $data['nom'] = strtoupper($data['nom']);
        }
        if (isset($data['prenom'])) {
            $data['prenom'] = strtoupper($data['prenom']);
        }
        return Collecteur::create($data);
    }

    public function updateCollecteur(Collecteur $collecteur, array $data)
    {
        if (isset($data['nom'])) {
            $data['nom'] = strtoupper($data['nom']);
        }
        if (isset($data['prenom'])) {
            $data['prenom'] = strtoupper($data['prenom']);
        }
        $collecteur->update($data);
        return $collecteur;
    }

    public function deleteCollecteur(Collecteur $collecteur)
    {
        $collecteur->delete();
    }
}
