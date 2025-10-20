<?php

namespace App\Livewire\Pages\Adhesions;

use App\Models\Adhesion;
use App\Services\AdhesionService;
use Livewire\Component;
use Livewire\WithPagination; // Add this trait

class ViewAdhesions extends Component
{
    use WithPagination; // Use the trait

    // Remove public $adhesions;

    protected $listeners = ['adhesion-deleted' => 'render']; // Change listener to render

    // Remove public function mount(AdhesionService $adhesionService)

    public function delete(AdhesionService $adhesionService, Adhesion $adhesion)
    {
        $adhesionService->delete($adhesion);
        $this->dispatch('adhesion-deleted');
        session()->flash('alert-success', 'Adhesion supprimée avec succès.');
        $this->dispatch('datatableUpdated');
        return $this->redirectRoute('adhesions', navigate: true);
    }

    public function render()
    {
        $adhesions = Adhesion::with(['membre', 'cycle', 'type'])->get(); // Fetch all data for client-side DataTables pagination
        return view('livewire.pages.adhesions.view-adhesions', [
            'adhesions' => $adhesions,
        ])->layout('layouts.base', ['title' => 'Liste des Adhesions']);
    }
}