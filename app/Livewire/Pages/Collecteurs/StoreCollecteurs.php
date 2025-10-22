<?php

namespace App\Livewire\Pages\Collecteurs;

use App\Http\Requests\StoreCollecteurRequest;
use App\Models\Collecteur;
use App\Models\User; // To fetch users for dropdown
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
                $this->user_id = $collecteur->user_id;
            }
            $this->authorize('update', $collecteur);
        } else {
            $this->authorize('create', Collecteur::class);
            $this->is_active = true; // Default to true for new collecteurs
            // Automatically assign current user if user_id is not set and user is authenticated
            if (auth()->check() && is_null($this->user_id)) {
                $this->user_id = auth()->id();
            }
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
                    $request->collecteurId = $this->collecteurId;

                    $validated = $this->validate($request->rules($this->collecteurId));
        $validated['nom'] = strtoupper($validated['nom']);
        $validated['prenom'] = strtoupper($validated['prenom']);

        if ($this->isEditMode) {
            $collecteur = $this->collecteurService->getCollecteurById($this->collecteurId);
            $this->collecteurService->update($collecteur, $validated);
            session()->flash('alert-success','Collecteur mis à jour avec succès.');
        } else {
            
            $this->collecteurService->create($validated);
            session()->flash('alert-success','Collecteur créé avec succès.');
        }
        return $this->redirectRoute('collecteurs', navigate: true);
    }

    public function getUsersProperty()
    {
        return $this->userService->getAllUsers(); // Fetch all users for the dropdown from service
    }

    public function render()
    {
        return view('livewire.pages.collecteurs.store-collecteurs')->layout('layouts.base', ['title' => 'Gestion des Collecteurs']);
    }
}
