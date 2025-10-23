<?php

namespace App\Livewire\Pages\Restitutions;

use App\Models\Restitution;
use App\Services\RestitutionService;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;

class ViewRestitutions extends Component
{
    use WithPagination;

    public $show = false; // 👈 Obligatoire pour le modal
    public $itemIdToDelete; // To store the ID of the item to delete
    public $confirmMessage; // To store the message for the modal
    public $restitutions; // Public property to hold the list of restitutions


    public function mount()
    {
        $this->restitutions = Restitution::with(['adhesion.membre', 'adhesion.cycle'])->get();
    }

    // Method to open the confirmation modal
    public function confirmDelete($id)
    {
        $restitution = Restitution::with(['adhesion.membre'])->find($id);
        $this->itemIdToDelete = $id;
        
        $membre = $restitution->adhesion->membre;
        $montant = number_format($restitution->montant, 0, ',', ' ');
        $date = $restitution->date->format('d/m/Y');

        $this->confirmMessage = "Confirmez-vous la suppression de la restitution de {$montant} F CFA du {$date} pour le membre {$membre->nom} {$membre->prenom} (Matricule: {$membre->matricule}) ? Cette action sera irréversible et pourrait engendrer des problèmes de cohérence.";
        
        $this->show = true; // Show the modal
        $this->dispatch('showBootstrapModal'); // Dispatch event to show modal via JS
    }

    // Method called when deletion is confirmed in the modal
    #[On('deleteConfirmed')]
    public function deleteConfirmed(RestitutionService $restitutionService)
    {
        if ($this->itemIdToDelete) {
            try {
                $restitution = Restitution::findOrFail($this->itemIdToDelete);
                $restitutionService->delete($restitution);
                $this->dispatch('alert', type: 'success', message: 'Restitution supprimée avec succès.');
            } catch (\Exception $e) {
                $this->dispatch('alert', type: 'error', message: 'Erreur lors de la suppression de la restitution.');
            }
            $this->itemIdToDelete = null; // Réinitialiser l'ID

            // Recharger les restitutions pour mettre à jour la liste
            $this->restitutions = Restitution::with(['adhesion.membre', 'adhesion.cycle'])->get();
        }
        $this->show = false; // Hide the modal
        $this->dispatch('hideBootstrapModal'); // Dispatch event to hide modal via JS
    }

    public function render()
    {
        return view('livewire.pages.restitutions.view-restitutions', [
            'restitutions' => $this->restitutions,
        ])->layout('layouts.base', ['title' => 'Liste des Restitutions']);
    }
}
