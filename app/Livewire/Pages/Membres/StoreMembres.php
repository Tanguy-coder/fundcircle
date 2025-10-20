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

    public string $matricule = '';
    public string $nom = '';
    public string $prenom = '';
    public ?string $date_naissance = null;
    public string $sexe = '';
    public ?string $beneficiaire = null;
    public ?string $tuteur = null;
    public ?string $cni = null;
    public ?string $address = null;
    public ?string $email = null;
    public ?string $telephone1 = null;
    public ?string $telephone2 = null;
    public string $date_inscription = '';
    public bool $is_active = true;
    public int $user_id;
    public ?int $type_id = null;

    public function mount($id = null)
    {
        if ($id) {
            $this->membre = Membre::findOrFail($id);
            $this->isEditMode = true;
            $this->matricule = $this->membre->matricule;
            $this->nom = $this->membre->nom;
            $this->prenom = $this->membre->prenom;
            $this->date_naissance = $this->membre->date_naissance;
            $this->sexe = $this->membre->sexe;
            $this->beneficiaire = $this->membre->beneficiaire;
            $this->tuteur = $this->membre->tuteur;
            $this->cni = $this->membre->cni;
            $this->address = $this->membre->address;
            $this->email = $this->membre->email;
            $this->telephone1 = $this->membre->telephone1;
            $this->telephone2 = $this->membre->telephone2;
            $this->date_inscription = $this->membre->date_inscription;
            $this->is_active = $this->membre->is_active;
            $this->user_id = $this->membre->user_id;
            $this->type_id = $this->membre->type_id;
        } else {
            $this->matricule = $this->generateSequentialMatricule();
            $this->date_inscription = now()->format('Y-m-d'); // Set default for new member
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

        // Ensure tuteur is null if empty, not an empty string
        if (empty($validated['tuteur'])) {
            $validated['tuteur'] = null;
        }

        $validated['nom'] = strtoupper($validated['nom']);

        if ($this->isEditMode) {
            // Remove matricule from validated data if in edit mode
            unset($validated['matricule']);
            $membreService->updateMembre($this->membre, $validated);
            session()->flash('alert-success', 'Membre mis à jour avec succès.');
            return $this->redirectRoute('membres',navigate:true);
        } else {

            $membreService->createMembre($validated);
            session()->flash('alert-success', 'Membre créé avec succès.');
            return $this->redirectRoute('membres.create',navigate:true);

        }


    }

    public function render()
    {
        $types = Type::where('is_active', true)->get();
        $query = Membre::query();

        if ($this->isEditMode && $this->membre) {
            $query->where('id', '!=', $this->membre->id);
        }

        $membres = $query->get();

        return view('livewire.pages.membres.store-membres', compact('types', 'membres'))->layout('layouts.base', ['title' => 'Gestion des Membres']);
    }
}
