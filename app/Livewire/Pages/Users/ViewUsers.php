<?php

namespace App\Livewire\Pages\Users;

use App\Models\User;
use Livewire\Component;
use App\Services\UserService;

class ViewUsers extends Component
{
    public function deleteUser($userId)
    {
        UserService::deleteUser($userId);
        session()->flash('alert-success', 'L\'utilisateur a été supprimé avec succès.');
    }

    public function render()
    {
        $users = User::all();

        return view('livewire.pages.users.view-users', [
            'users' => $users,
        ])->layout('layouts.base', ['title' => 'Liste des Utilisateurs']);
    }
}