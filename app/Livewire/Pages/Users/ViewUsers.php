<?php

namespace App\Livewire\Pages\Users;

use App\Models\User;
use Livewire\Component;
use App\Services\UserService;
use Livewire\Attributes\On;

class ViewUsers extends Component
{
    public $show = false; // 👈 Obligatoire pour le modal
    public $itemIdToDelete;
    public $confirmMessage;
    public $users; // Public property to hold the list of users


    public function mount()
    {
        $this->authorize('viewAny', User::class);
        $this->users = User::all();
    }

    // Method to open the confirmation modal
    public function confirmDelete($id)
    {
        $user = User::find($id); // Fetch the user to get its details
        $this->itemIdToDelete = $id;
        $this->confirmMessage = "Confirmez-vous la suppression de'utilisateur {$user->nom} {$user->prenom} (Nom d'utilisateur: {$user->username}) ? Cette action sera irréversible et pourrait engendrer des problèmes de cohérence.";
        $this->show = true; // Show the modal
        $this->dispatch('showBootstrapModal'); // Dispatch event to show modal via JS
    }

    // Method called when deletion is confirmed in the modal
    #[On('deleteConfirmed')]
    public function deleteConfirmed(UserService $userService)
    {
        if ($this->itemIdToDelete) {
            $user = $userService->getUserById($this->itemIdToDelete);
            if ($user) {
                try {
                    $this->authorize('delete', $user);
                    $userService->delete($user);
                    $this->dispatch('alert', type: 'success', message: 'L\'utilisateur a été supprimé avec succès.');
                } catch (\Exception $e) {
                    $this->dispatch('alert', type: 'error', message: 'Erreur lors de la suppression de l\'utilisateur.');
                }
            } else {
                $this->dispatch('alert', type: 'error', message: 'Utilisateur non trouvé.');
            }
            $this->itemIdToDelete = null; // Reset ID

            // Re-fetch users to update the list
            $this->users = User::all();
        }
        $this->show = false; // Hide the modal
        $this->dispatch('hideBootstrapModal'); // Dispatch event to hide modal via JS
    }

    public function render()
    {
        $this->authorize('viewAny', User::class); // Keep authorization here
        return view('livewire.pages.users.view-users', [
            'users' => $this->users, // Use the public property
        ])->layout('layouts.base', ['title' => 'Liste des Utilisateurs']);
    }
}
