<?php

namespace App\Livewire\Pages\Cycles;

use App\Models\Cycle;
use App\Services\CycleService;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination; // Add this trait

class ViewCycles extends Component
{
    use WithPagination; // Use the trait

    public $show = false; // 👈 Obligatoire pour le modal
    public $itemIdToDelete; // To store the ID of the item to delete
    public $confirmMessage; // To store the message for the modal
    public $cycles; // Public property to hold the list of cycles


    public function mount()
    {
        $this->cycles = Cycle::with('user')->get();
    }

    // Method to open the confirmation modal
    public function confirmDelete($id)
    {
        $cycle = Cycle::find($id); // Fetch the cycle to get its details
        $this->itemIdToDelete = $id;
        $this->confirmMessage = "Confirmez-vous la suppression du cycle {$cycle->libelle} ? Cette action sera irréversible et pourrait engendrer des problèmes de cohérence.";
        $this->show = true; // Show the modal
        $this->dispatch('showBootstrapModal'); // Dispatch event to show modal via JS
        $this->dispatch('log', message: $this->confirmMessage); // Log confirmMessage for debugging
    }

    // Method called when deletion is confirmed in the modal
    #[On('deleteConfirmed')]
    public function deleteConfirmed(CycleService $cycleService)
    {
        if ($this->itemIdToDelete) {
            try {
                $cycle = Cycle::findOrFail($this->itemIdToDelete);
                $cycleService->delete($cycle);
                $this->dispatch('alert', type: 'success', message: 'Cycle supprimé avec succès.');
            } catch (\Exception $e) {
                $this->dispatch('alert', type: 'error', message: 'Erreur lors de la suppression du cycle.');
            }
            $this->itemIdToDelete = null; // Reset ID

            // Re-fetch cycles to update the list
            $this->cycles = Cycle::with('user')->get();
        }
        $this->show = false; // Hide the modal
        $this->dispatch('hideBootstrapModal'); // Dispatch event to hide modal via JS
    }

    public function render()
    {
        return view('livewire.pages.cycles.view-cycles', [
            'cycles' => $this->cycles,
        ])->layout('layouts.base', ['title' => 'Liste des Cycles']);
    }
}
