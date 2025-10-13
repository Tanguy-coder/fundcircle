<?php

namespace App\Livewire\Pages\Collectes;

use App\Models\Collecte;
use App\Services\CollecteService;
use Livewire\Component;

class ViewCollectes extends Component
{
    public $collectes;

    protected $listeners = ['collecte-deleted' => 'mount'];

    protected CollecteService $collecteService;

    public function boot(CollecteService $collecteService)
    {
        $this->collecteService = $collecteService;
    }

    public function mount()
    {
        $this->collectes = $this->collecteService->getAll();
    }

    public function delete(Collecte $collecte)
    {
        $this->collecteService->deleteCollecte($collecte);
        $this->dispatch('collecte-deleted');
        session()->flash('alert-success', 'Collecte supprimée avec succès.');
    }

    public function render()
    {
        return view('livewire.pages.collectes.view-collectes')->layout('layouts.base', ['title' => 'Liste des Collectes']);
    }
}
