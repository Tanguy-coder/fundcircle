<?php

namespace App\Livewire\Pages\Seances;

use App\Models\Seance;
use App\Services\SeanceService;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination; // Add this trait

class ViewSeances extends Component
{
    use WithPagination; // Use the trait

    public $show = false; // 👈 Obligatoire pour le modal
    public $itemIdToDelete; // To store the ID of the item to delete
    public $confirmMessage; // To store the message for the modal
    public $seances; // Public property to hold the list of seances


    public function mount()
    {
        $this->seances = Seance::with(['cycle', 'user'])->withSum('collectes', 'montant')->get();
    }

    // Method to open the confirmation modal
    public function confirmDelete($id)
    {
        $seance = Seance::with(['cycle'])->find($id); // Fetch the seance to get its details
        $this->itemIdToDelete = $id;
        $this->confirmMessage = "Confirmez-vous la suppression de la séance du {$seance->date->format('d/m/Y')} (Cycle: {$seance->cycle->libelle}) ? Cette action sera irréversible et pourrait engendrer des problèmes de cohérence.";
        $this->show = true; // Show the modal
        $this->dispatch('showBootstrapModal'); // Dispatch event to show modal via JS
    }

    // Method called when deletion is confirmed in the modal
    #[On('deleteConfirmed')]
    public function deleteConfirmed(SeanceService $seanceService)
    {
        if ($this->itemIdToDelete) {
            try {
                $seance = Seance::findOrFail($this->itemIdToDelete);
                $seanceService->delete($seance);
                $this->dispatch('alert', type: 'success', message: 'Séance supprimée avec succès.');
            } catch (\Exception $e) {
                $this->dispatch('alert', type: 'error', message: 'Erreur lors de la suppression de la séance.');
            }
            $this->itemIdToDelete = null; // Reset ID

            // Recharger les séances pour mettre à jour la liste
            $this->seances = Seance::with(['cycle', 'user'])->withSum('collectes', 'montant')->get();
        }
        $this->show = false; // Hide the modal
        $this->dispatch('hideBootstrapModal'); // Dispatch event to hide modal via JS
    }

    public function render()
    {
        return view('livewire.pages.seances.view-seances', [
            'seances' => $this->seances,
        ])->layout('layouts.base', ['title' => 'Liste des Séances']);
    }
}
