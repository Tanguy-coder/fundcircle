<?php

namespace App\Livewire\Pages\Users;

use App\Models\Role;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Illuminate\Support\Collection;
use App\Http\Requests\StoreUserRequest;

class StoreUsers extends Component
{
    public bool $isEditMode = false;

    public ?User $user = null;
    public string $nom = '';
    public string $prenom = '';
    public string $username = '';
    public string $email = '';
    public string $telephone1 = '';
    public ?string $telephone2 = null;
    public ?string $adresse = null;
    public bool $is_active = true;
    public ?string $membres_id = null;
    public string $password = '';
    public string $password_confirmation = '';
    public array $selectedRoles = [];

    public ?int $userId = null;

    protected UserService $userService;

    public function boot(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function mount($userId = null)
    {
        $this->userId = $userId;
        if ($this->userId) {
            $this->user = User::findOrFail($this->userId);
            $this->isEditMode = true;
            $this->nom = $this->user->nom;
            $this->prenom = $this->user->prenom;
            $this->username = $this->user->username ?? '';
            $this->email = $this->user->email ?? '';
            $this->telephone1 = $this->user->telephone1;
            $this->telephone2 = $this->user->telephone2;
            $this->adresse = $this->user->adresse;
            $this->is_active = $this->user->is_active;
            $this->membres_id = $this->user->membres_id;
            $this->selectedRoles = $this->user->roles->pluck('id')->map(fn ($id) => (string) $id)->toArray();
            $this->authorize('update', $this->user);
        } else {
            $this->authorize('create', User::class);
        }
    }

    public function backtoList()
    {
        return $this->redirectRoute('users', navigate: true);
    }

    public function saveUser()
    {
        if ($this->isEditMode) {
            $this->authorize('update', $this->user);
        } else {
            $this->authorize('create', User::class);
        }

        if ($this->email === '') {
            $this->email = null;
        }

        // Manually instantiate the FormRequest
        $formRequest = new StoreUserRequest();
        // Set the userId to ignore for unique rules
        $formRequest->userIdToIgnore = $this->user?->id;

        // Get the rules from the FormRequest
        $rules = $formRequest->rules();

        // Validate the component's properties against these rules
        $validatedData = $this->validate($rules);

        $serviceData = [
            'nom' => $validatedData['nom'],
            'prenom' => $validatedData['prenom'],
            'username' => $validatedData['username'],
            'email' => $validatedData['email'],
            'telephone1' => $validatedData['telephone1'],
            'telephone2' => $validatedData['telephone2'],
            'adresse' => $validatedData['adresse'],
            'is_active' => $validatedData['is_active'],
            'membres_id' => $validatedData['membres_id'],
            'role_ids' => $validatedData['selectedRoles'],
        ];

        if (!empty($validatedData['password'])) {
            $serviceData['password'] = $validatedData['password'];
        }

        if ($this->isEditMode) {
            $this->userService->update($this->user, $serviceData);
            session()->flash('alert-success', 'L\'utilisateur ' . $serviceData['nom'] . ' ' . $serviceData['prenom'] . ' a été mis à jour avec succès');
        } else {
            $this->userService->create($serviceData);
            session()->flash('alert-success', 'L\'utilisateur ' . $serviceData['nom'] . ' ' . $serviceData['prenom'] . ' a été créé avec succès');
        }

        return $this->redirectRoute('users', navigate: true);
    }

    public function getRolesProperty(): Collection
    {
        return Role::all();
    }

    public function render()
    {
        return view('livewire.pages.users.store-users')->layout('layouts.base', ['title' => 'Gestion des Utilisateurs']);
    }
}
