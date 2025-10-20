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
        if (isset($data['date_naissance']) && $data['date_naissance'] === '') {
            $data['date_naissance'] = null;
        }
        if (isset($data['beneficiaire']) && $data['beneficiaire'] === '') {
            $data['beneficiaire'] = null;
        }
        if (isset($data['telephone1']) && $data['telephone1'] === '') {
            $data['telephone1'] = null;
        }

        if (isset($data['nom'])) {
            $data['nom'] = strtoupper($data['nom']);
        }
        if (isset($data['prenom'])) {
            $data['prenom'] = strtoupper($data['prenom']);
        }
        if (isset($data['beneficiaire'])) {
            $data['beneficiaire'] = strtoupper($data['beneficiaire']);
        }

        return Membre::create($data);
    }

    public function updateMembre(Membre $membre, array $data)
    {
        if (isset($data['email']) && $data['email'] === '') {
            $data['email'] = null;
        }
        if (isset($data['date_naissance']) && $data['date_naissance'] === '') {
            $data['date_naissance'] = null;
        }
        if (isset($data['beneficiaire']) && $data['beneficiaire'] === '') {
            $data['beneficiaire'] = null;
        }
        if (isset($data['telephone1']) && $data['telephone1'] === '') {
            $data['telephone1'] = null;
        }

        if (isset($data['nom'])) {
            $data['nom'] = strtoupper($data['nom']);
        }
        if (isset($data['prenom'])) {
            $data['prenom'] = strtoupper($data['prenom']);
        }
        if (isset($data['beneficiaire'])) {
            $data['beneficiaire'] = strtoupper($data['beneficiaire']);
        }

        $membre->update($data);
        return $membre;
    }

    public function deleteMembre(Membre $membre)
    {
        $membre->delete();
    }
}
