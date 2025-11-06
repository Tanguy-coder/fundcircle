<?php

namespace App\Livewire\Pages\Collectes;

use App\Models\Collecte;
use App\Models\Cycle;
use App\Models\Type;
use App\Services\CollecteService;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;

class ViewCollectes extends Component
{
    use WithPagination;

    public $show = false; // 👈 Obligatoire pour le modal
    public $itemIdToDelete; // To store the ID of the item to delete
    public $confirmMessage; // To store the message for the modal
    public $collectes; // Public property to hold the list of collectes
    public $types = []; // For the modal dropdown
    public $cycles = []; // For the modal dropdown

    protected CollecteService $collecteService;

    public function boot(CollecteService $collecteService)
    {
        $this->collecteService = $collecteService;
    }

    public function mount()
    {
        $this->collectes = Collecte::with(['seance', 'collecteur', 'adhesion'])->get();
        $this->types = Type::where('is_active', true)->orderBy('libelle')->get();
        $this->cycles = Cycle::orderBy('libelle')->get();
    }

    // Method to open the confirmation modal
    public function confirmDelete($id)
    {
        $collecte = Collecte::with(['seance', 'collecteur', 'membre'])->find($id);
        $this->itemIdToDelete = $id;
        $this->confirmMessage = "Confirmez-vous la suppression de la collecte du {$collecte->seance->date->format('d/m/Y')} par {$collecte->collecteur->nom} {$collecte->collecteur->prenom} pour le membre {$collecte->membre->nom} {$collecte->membre->prenom} ({$collecte->membre->matricule}) ? Cette action sera irréversible et pourrait engendrer des problèmes de cohérence.";
        $this->show = true; // Show the modal
        $this->dispatch('showBootstrapModal'); // Dispatch event to show modal via JS
    }

    // Method called when deletion is confirmed in the modal
    #[On('deleteConfirmed')]
    public function deleteConfirmed(CollecteService $collecteService)
    {
        if ($this->itemIdToDelete) {
            try {
                $collecte = Collecte::findOrFail($this->itemIdToDelete);
                $collecteService->delete($collecte);
                $this->dispatch('alert', type: 'success', message: 'Collecte supprimée avec succès.');
            } catch (\Exception $e) {
                $this->dispatch('alert', type: 'error', message: 'Erreur lors de la suppression de la collecte.');
            }
            $this->itemIdToDelete = null; // Reset ID

            // Re-fetch collectes to update the list
            $this->collectes = Collecte::with(['seance', 'collecteur', 'adhesion'])->get();
        }
        $this->show = false; // Hide the modal
        $this->dispatch('hideBootstrapModal'); // Dispatch event to hide modal via JS
    }

    public function render()
    {
        return view('livewire.pages.collectes.view-collectes', [
            'collectes' => $this->collectes,
            'types' => $this->types,
            'cycles' => $this->cycles,
        ])->layout('layouts.base', ['title' => 'Liste des Collectes']);
    }
}
