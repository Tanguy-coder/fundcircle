<?php

namespace App\Livewire\Pages\Membres;

use App\Models\Membre;
use App\Services\MembreService;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination; // Add this trait

class ViewMembres extends Component
{
    use WithPagination; // Use the trait

    public $show = false; // 👈 Obligatoire pour le modal
    public $itemIdToDelete; // To store the ID of the membre to delete
    public $confirmMessage; // To store the message for the modal
    public $membres; // Public property to hold the list of members

    public function mount()
    {
        $this->membres = Membre::with(['tuteur', 'type'])->get();
    }

    // Method to open the confirmation modal
    public function confirmDelete($id)
    {
        $membre = Membre::find($id); // Fetch the membre to get its details
        $this->itemIdToDelete = $id;
        $this->confirmMessage = "Confirmez-vous la suppression du membre {$membre->nom} {$membre->prenom} (Matricule: {$membre->matricule}) ? Cette action sera irréversible et pourrait engendrer des problèmes de cohérence.";
        $this->show = true; // Show the modal
        $this->dispatch('showBootstrapModal'); // Dispatch event to show modal via JS
    }

    // Method called when deletion is confirmed in the modal
    #[On('deleteConfirmed')]
    public function deleteConfirmed(MembreService $membreService)
    {
        if ($this->itemIdToDelete) {
            try {
                $membre = Membre::findOrFail($this->itemIdToDelete);
                $membreService->delete($membre);
                $this->dispatch('alert', type: 'success', message: 'Membre supprimé avec succès.');
            } catch (\Exception $e) {
                $this->dispatch('alert', type: 'error', message: 'Erreur lors de la suppression du membre.');
            }
            $this->itemIdToDelete = null; // Reset ID

            // Re-fetch members to update the list
            $this->membres = Membre::with(['tuteur', 'type'])->get();
        }
        $this->show = false; // Hide the modal
        $this->dispatch('hideBootstrapModal'); // Dispatch event to hide modal via JS
    }

    public function render()
    {
        return view('livewire.pages.membres.view-membres', [
            'membres' => $this->membres,
        ])->layout('layouts.base', ['title' => 'Liste des Membres']);
    }
}
