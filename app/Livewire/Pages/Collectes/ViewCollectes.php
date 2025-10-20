<?php

namespace App\Livewire\Pages\Collectes;

use App\Models\Collecte;
use App\Services\CollecteService;
use Livewire\Component;
use Livewire\WithPagination; // Add this trait

class ViewCollectes extends Component
{
    use WithPagination; // Use the trait

    // Remove public $collectes;

    protected $listeners = ['collecte-deleted' => 'render']; // Change listener to render

    protected CollecteService $collecteService;

    public function boot(CollecteService $collecteService)
    {
        $this->collecteService = $collecteService;
    }

    // Remove public function mount()

    public function delete(Collecte $collecte)
    {
        $this->collecteService->deleteCollecte($collecte);
        $this->dispatch('collecte-deleted');
        session()->flash('alert-success', 'Collecte supprimée avec succès.');
        $this->dispatch('datatableUpdated');
    }

    public function render()
    {
        $collectes = Collecte::with(['adhesion.membre', 'membre', 'collecteur', 'seance', 'user'])->get(); // Fetch all data for client-side DataTables pagination
        return view('livewire.pages.collectes.view-collectes', [
            'collectes' => $collectes,
        ])->layout('layouts.base', ['title' => 'Liste des Collectes']);
    }
}