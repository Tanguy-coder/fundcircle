<?php

namespace App\Livewire\Pages\ProgCollecteurs;

use App\Models\CollecteurProg;
use App\Services\ProgCollecteurService;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;

class ViewProgCollecteurs extends Component
{
    use WithPagination;

    public $show = false; // 👈 Obligatoire pour le modal
    public $itemIdToDelete; // To store the ID of the item to delete
    public $confirmMessage; // To store the message for the modal
    public $progs; // Public property to hold the list of programmations


    public function mount()
    {
        $this->progs = CollecteurProg::with(['collecteur', 'type', 'cycle'])->get();
    }

    // Method to open the confirmation modal
    public function confirmDelete($id)
    {
        $prog = CollecteurProg::with(['collecteur', 'cycle'])->find($id);
        $this->itemIdToDelete = $id;
        $this->confirmMessage = "Confirmez-vous la suppression de la programmation du collecteur {$prog->collecteur->nom} {$prog->collecteur->prenom} pour le cycle {$prog->cycle->libelle} ? Cette action sera irréversible et pourrait engendrer des problèmes de cohérence.";
        $this->show = true; // Show the modal
        $this->dispatch('showBootstrapModal'); // Dispatch event to show modal via JS
    }

    // Method called when deletion is confirmed in the modal
    #[On('deleteConfirmed')]
    public function deleteConfirmed(ProgCollecteurService $progCollecteurService)
    {
        if ($this->itemIdToDelete) {
            try {
                $prog = CollecteurProg::findOrFail($this->itemIdToDelete);
                $progCollecteurService->delete($prog);
                $this->dispatch('alert', type: 'success', message: 'Programmation supprimée avec succès.');
            } catch (\Exception $e) {
                $this->dispatch('alert', type: 'error', message: 'Erreur lors de la suppression de la programmation.');
            }
            $this->itemIdToDelete = null; // Reset ID

            // Re-fetch progs to update the list
            $this->progs = CollecteurProg::with(['collecteur', 'type', 'cycle'])->get();
        }
        $this->show = false; // Hide the modal
        $this->dispatch('hideBootstrapModal'); // Dispatch event to hide modal via JS
    }

    public function render()
    {
        return view('livewire.pages.prog-collecteurs.view-prog-collecteurs', [
            'progs' => $this->progs,
        ])->layout('layouts.base', ['title' => 'Liste des Programmations Collecteurs']);
    }
}
