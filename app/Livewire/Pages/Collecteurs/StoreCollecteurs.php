<?php

namespace App\Livewire\Pages\Collecteurs;

use App\Http\Requests\StoreCollecteurRequest;
use App\Models\Collecteur;
use App\Models\User;
use App\Services\CollecteurService;
use App\Services\UserService;
use Livewire\Component;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Log;

class StoreCollecteurs extends Component
{
    public $collecteurId;
    public $nom;
    public $prenom;
    public $email;
    public $telephone1;
    public $telephone2;
    public bool $is_active = true;
    public $user_id;
    public $userName;

    public $isEditMode = false;

    protected $collecteurService;
    protected $userService;

    public function boot(CollecteurService $collecteurService, UserService $userService)
    {
        $this->collecteurService = $collecteurService;
        $this->userService = $userService;
    }

    public function mount($id = null)
    {
        if ($id) {
            $this->isEditMode = true;
            $this->collecteurId = $id;
            $collecteur = $this->collecteurService->getCollecteurById($id);
            if ($collecteur) {
                $this->nom = $collecteur->nom;
                $this->prenom = $collecteur->prenom;
                $this->email = $collecteur->email;
                $this->telephone1 = $collecteur->telephone1;
                $this->telephone2 = $collecteur->telephone2;
                $this->is_active = $collecteur->is_active;
                $this->user_id = $collecteur->user_id; // Keep for reference
                $this->userName = $collecteur->user->username; // Set username for display
            }
            $this->authorize('update', $collecteur);
        } else {
            $this->authorize('create', Collecteur::class);
            $this->is_active = true; // Default to true for new collecteurs
        }
    }

    public function store()
    {
        if ($this->isEditMode) {
            $collecteur = $this->collecteurService->getCollecteurById($this->collecteurId);
            $this->authorize('update', $collecteur);
        } else {
            $this->authorize('create', Collecteur::class);
        }

        $request = new StoreCollecteurRequest();
        $rules = $request->rules($this->collecteurId);
        // user_id is no longer part of the form
        unset($rules['user_id']);

        $validated = $this->validate($rules);
        $validated['nom'] = strtoupper($validated['nom']);
        $validated['prenom'] = strtoupper($validated['prenom']);

        if ($this->isEditMode) {
            $collecteur = $this->collecteurService->getCollecteurById($this->collecteurId);
            $this->collecteurService->update($collecteur, $validated);
            session()->flash('alert-success','Collecteur mis à jour avec succès.');
        } else {
            // Manually add the authenticated user's ID for creation
            $validated['user_id'] = auth()->id();
            $this->collecteurService->create($validated);
            session()->flash('alert-success','Collecteur créé avec succès.');
        }
        return $this->redirectRoute('collecteurs', navigate: true);
    }

    public function render()
    {
        return view('livewire.pages.collecteurs.store-collecteurs')->layout('layouts.base', ['title' => 'Gestion des Collecteurs']);
    }
}