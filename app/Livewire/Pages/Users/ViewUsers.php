<?php

namespace App\Livewire\Pages\Users;

use App\Models\User;
use Livewire\Component;
use App\Services\UserService;

class ViewUsers extends Component
{
    protected UserService $userService;

    public function boot(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function deleteUser($userId)
    {
        $user = $this->userService->getUserById($userId);
        if ($user) {
            $this->authorize('delete', $user);
            $this->userService->deleteUser($user);
            session()->flash('alert-success', 'L\'utilisateur a été supprimé avec succès.');
            $this->dispatch('datatableUpdated');
        } else {
            session()->flash('alert-error', 'Utilisateur non trouvé.');
        }
        return redirect()->route('users');
    }

    public function render()
    {
        $this->authorize('viewAny', User::class);
        $users = User::all();

        return view('livewire.pages.users.view-users', [
            'users' => $users,
        ])->layout('layouts.base', ['title' => 'Liste des Utilisateurs']);
    }
}
