<?php

namespace App\Livewire\Pages\Roles;

use Livewire\Component;
use App\Models\Role;
use App\Services\RoleService;
use Livewire\Attributes\On;

class ViewRoles extends Component
{
    public $show = false; // 👈 Obligatoire pour le modal
    public $itemIdToDelete; // To store the ID of the item to delete
    public $confirmMessage; // To store the message for the modal
    public $roles; // Public property to hold the list of roles


    public function mount()
    {
        $this->authorize('viewAny', Role::class);
        $this->roles = Role::with('permissions')->latest()->get();
    }

    // Method to open the confirmation modal
    public function confirmDelete($id)
    {
        $role = Role::find($id); // Fetch the role to get its details
        $this->itemIdToDelete = $id;
        $this->confirmMessage = "Confirmez-vous la suppression du rôle {$role->nom} ? Cette action sera irréversible et pourrait engendrer des problèmes de cohérence.";
        $this->show = true; // Show the modal
        $this->dispatch('showBootstrapModal'); // Dispatch event to show modal via JS
    }

    // Method called when deletion is confirmed in the modal
    #[On('deleteConfirmed')]
    public function deleteConfirmed(RoleService $roleService)
    {
        if ($this->itemIdToDelete) {
            $role = $roleService->getRoleById($this->itemIdToDelete);
            if ($role) {
                try {
                    $this->authorize('delete', $role);
                    $roleService->delete($role);
                    $this->dispatch('alert', type: 'success', message: 'Rôle supprimé avec succès.');
                } catch (\Exception $e) {
                    $this->dispatch('alert', type: 'error', message: 'Erreur lors de la suppression du rôle.');
                }
            } else {
                $this->dispatch('alert', type: 'error', message: 'Rôle non trouvé.');
            }
            $this->itemIdToDelete = null; // Réinitialiser l'ID

            // Recharger les rôles pour mettre à jour la liste
            $this->roles = Role::with('permissions')->latest()->get();
        }
        $this->show = false; // Hide the modal
        $this->dispatch('hideBootstrapModal'); // Dispatch event to hide modal via JS
    }

    public function render()
    {
        $this->authorize('viewAny', Role::class); // Garder l'autorisation ici
        return view('livewire.pages.roles.view-roles', [
            'roles' => $this->roles, // Utiliser la propriété publique
        ])->layout('layouts.base', ['title' => 'Gestion des Rôles']);
    }
}
