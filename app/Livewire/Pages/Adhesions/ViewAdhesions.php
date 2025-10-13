<?php

namespace App\Livewire\Pages\Adhesions;

use App\Models\Adhesion;
use App\Services\AdhesionService;
use Livewire\Component;

class ViewAdhesions extends Component
{
    public $adhesions;

    protected $listeners = ['adhesion-deleted' => 'mount'];

    public function mount(AdhesionService $adhesionService)
    {
        $this->adhesions = $adhesionService->getAll();
    }

    public function delete(AdhesionService $adhesionService, Adhesion $adhesion)
    {
        $adhesionService->delete($adhesion);
        $this->dispatch('adhesion-deleted');
        session()->flash('alert-success', 'Adhesion supprimée avec succès.');
        return $this->redirectRoute('adhesions', navigate: true);
    }

    public function render()
    {
        return view('livewire.pages.adhesions.view-adhesions')->layout('layouts.base', ['title' => 'Liste des Adhesions']);
    }
}
