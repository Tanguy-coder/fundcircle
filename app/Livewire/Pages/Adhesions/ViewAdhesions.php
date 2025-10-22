<?php

namespace App\Livewire\Pages\Adhesions;

use App\Models\Adhesion;
use App\Services\AdhesionService;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination; // Add this trait

class ViewAdhesions extends Component
{
    use WithPagination; // Use the trait

    public $show = false; // 👈 Obligatoire pour le modal
    public $itemIdToDelete;
    public $confirmMessage;
    public $adhesions; // Public property to hold the list of adhesions

    public function mount()
    {
        $this->adhesions = Adhesion::with(['membre', 'cycle', 'type'])
            ->withSum('collectes', 'montant')
            ->withSum('restitutions', 'montant')
            ->get();
    }

    // Method to open the confirmation modal
    public function confirmDelete($id)
    {
        $adhesion = Adhesion::with(['membre', 'cycle'])->find($id);
        $this->itemIdToDelete = $id;
        $this->confirmMessage = "Confirmez-vous la suppression de l\'adhésion du membre {$adhesion->membre->nom} {$adhesion->membre->prenom} (Cycle: {$adhesion->cycle->libelle}) ? Cette action sera irréversible et pourrait engendrer des problèmes de cohérence.";
        $this->show = true; // Show the modal
        $this->dispatch('showBootstrapModal'); // Dispatch event to show modal via JS
    }

    // Method called when deletion is confirmed in the modal
    #[On('deleteConfirmed')]
    public function deleteConfirmed(AdhesionService $adhesionService)
    {
        if ($this->itemIdToDelete) {
            try {
                $adhesion = Adhesion::findOrFail($this->itemIdToDelete);
                $adhesionService->delete($adhesion);
                $this->dispatch('alert', type: 'success', message: 'Adhesion supprimée avec succès.');
            } catch (\Exception $e) {
                $this->dispatch('alert', type: 'error', message: 'Erreur lors de la suppression de l\'adhésion.');
            }
            $this->itemIdToDelete = null; // Reset ID

            // Re-fetch adhesions to update the list
            $this->adhesions = Adhesion::with(['membre', 'cycle', 'type'])->get();
        }
        $this->show = false; // Hide the modal
        $this->dispatch('hideBootstrapModal'); // Dispatch event to hide modal via JS
    }

    public function render()
    {
        return view('livewire.pages.adhesions.view-adhesions', [
            'adhesions' => $this->adhesions,
        ])->layout('layouts.base', ['title' => 'Liste des Adhesions']);
    }
}
