<?php

namespace App\Livewire\Pages\Users;

use App\Models\User;
use App\Services\UserService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProfilUsers extends Component
{
    public User $user;
    public string $nom = '';
    public string $prenom = '';
    public string $username = '';
    public string $email = '';
    public string $telephone1 = '';
    public ?string $telephone2 = null;
    public ?string $adresse = null;

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    protected UserService $userService;

    public function boot(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function mount()
    {
        $this->user = Auth::user();
        $this->nom = $this->user->nom;
        $this->prenom = $this->user->prenom;
        $this->username = $this->user->username ?? '';
        $this->email = $this->user->email ?? '';
        $this->telephone1 = $this->user->telephone1;
        $this->telephone2 = $this->user->telephone2;
        $this->adresse = $this->user->adresse;
    }

    public function updatePassword()
    {

        $validatedData = $this->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        // Récupérer les IDs des rôles actuels pour éviter qu'ils ne soient effacés.
        $currentRoleIds = $this->user->roles->pluck('id')->toArray();

        $this->userService->update($this->user, [
            'password' => $validatedData['password'],
            'role_ids' => $currentRoleIds, // Assurer la préservation des rôles
        ]);

        session()->flash('alert-success', 'Votre mot de passe a été mis à jour avec succès.');

        // Clear password fields
        $this->current_password = '';
        $this->password = '';
        $this->password_confirmation = '';
    }

    public function render()
    {
        return view('livewire.pages.users.profil-users')->layout('layouts.base', ['title' => 'Mon Profil']);
    }
}