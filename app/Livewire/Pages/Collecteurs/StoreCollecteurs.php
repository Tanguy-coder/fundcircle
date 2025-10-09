<?php

namespace App\Livewire\Pages\Collecteurs;

use App\Http\Requests\StoreCollecteurRequest;
use App\Models\Collecteur;
use App\Models\User; // To fetch users for dropdown
use App\Services\CollecteurService;
use App\Services\UserService;
use Livewire\Component;
use Illuminate\Auth\Access\AuthorizationException;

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

    public function rules()
    {
        $request = new StoreCollecteurRequest();
        $rules = $request->rules($this->collecteurId);
        return $rules;
    }

    public function store()
    {
        try {
            if ($this->isEditMode) {
                $collecteur = $this->collecteurService->getCollecteurById($this->collecteurId);
                $this->authorize('update', $collecteur);
            } else {
                $this->authorize('create', Collecteur::class);
            }

            $this->validate();
            // Temporarily dump validation errors to debug
            // dd($this->getErrorBag()->toArray());

            $data = [
                'nom' => $this->nom,
                'prenom' => $this->prenom,
                'email' => $this->email,
                'telephone1' => $this->telephone1,
                'telephone2' => $this->telephone2,
                'is_active' => $this->is_active,
                'user_id' => $this->user_id,
            ];

            if ($this->isEditMode) {
                $collecteur = $this->collecteurService->getCollecteurById($this->collecteurId);
                $this->collecteurService->updateCollecteur($collecteur, $data);
                session()->flash('alert-success', 'Collecteur mis à jour avec succès.');
            } else {
                $this->collecteurService->createCollecteur($data);
                session()->flash('alert-success', 'Collecteur créé avec succès.');
            }
        } catch (AuthorizationException $e) {
            session()->flash('alert-error', 'Vous n\'avez pas la permission d\'effectuer cette action.');
        } catch (\Exception $e) {
            Log::error("Error creating/updating collecteur: " . $e->getMessage());
            session()->flash('alert-error', 'Une erreur est survenue lors de l\'opération. Veuillez consulter les logs.');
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