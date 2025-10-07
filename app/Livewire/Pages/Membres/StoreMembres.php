<?php

namespace App\Livewire\Pages\Membres;

use App\Http\Requests\StoreMembreRequest;
use App\Models\Membre;
use App\Services\MembreService;
use App\Models\Type;
use Livewire\Component;

class StoreMembres extends Component
{
    public ?Membre $membre = null;
    public bool $isEditMode = false;

    public string $matriccule = '';
    public string $nom = '';
    public string $prenom = '';
    public string $date_naissance = '';
    public string $sexe = '';
    public string $beneficiaire = '';
    public ?int $tuteur = null;
    public string $cni = '';
    public string $address = '';
    public string $email = '';
    public string $telephone1 = '';
    public string $telephone2 = '';
    public string $date_inscription = '';
    public bool $is_active = true;
    public int $user_id;
    public int $type_id;

    public function mount(Membre $membre = null)
    {
        if ($membre->exists) {
            $this->membre = $membre;
            $this->isEditMode = true;
            $this->matriccule = $membre->matriccule;
            $this->nom = $membre->nom;
            $this->prenom = $membre->prenom;
            $this->date_naissance = $membre->date_naissance;
            $this->sexe = $membre->sexe;
            $this->beneficiaire = $membre->beneficiaire;
            $this->tuteur = $membre->tuteur;
            $this->cni = $membre->cni;
            $this->address = $membre->address;
            $this->email = $membre->email;
            $this->telephone1 = $membre->telephone1;
            $this->telephone2 = $membre->telephone2;
            $this->date_inscription = $membre->date_inscription;
            $this->is_active = $membre->is_active;
            $this->user_id = $membre->user_id;
            $this->type_id = $membre->type_id;
        } else {
            $this->matriccule = $this->generateSequentialMatricule();
        }
        $this->user_id = auth()->id();
    }

    private function generateSequentialMatricule()
    {
        $lastMembre = Membre::orderBy('id', 'desc')->first();
        if ($lastMembre && is_numeric($lastMembre->matricule)) {
            $newMatricule = (int)$lastMembre->matricule + 1;
        } else {
            $newMatricule = 100001;
        }

        return str_pad($newMatricule, 6, '0', STR_PAD_LEFT);
    }

    public function store(MembreService $membreService)
    {
        $request = new StoreMembreRequest();
        $request->membreIdToIgnore = $this->membre?->id;

        $validated = $this->validate($request->rules());

        if ($this->isEditMode) {
            $membreService->updateMembre($this->membre, $validated);
            session()->flash('alert-success', 'Membre mis à jour avec succès.');
        } else {
            $membreService->createMembre($validated);
            session()->flash('alert-success', 'Membre créé avec succès.');
        }

        return redirect()->route('membres');
    }

    public function render()
    {
        $types = Type::all();
        return view('livewire.pages.membres.store-membres', compact('types'))->layout('layouts.base', ['title' => 'Gestion des Membres']);
    }
}
