<?php

namespace App\Livewire\Pages\Restitutions;

use App\Models\Restitution;
use App\Services\RestitutionService;
use Livewire\Component;
use Livewire\WithPagination; // Add this trait

class ViewRestitutions extends Component
{
    use WithPagination; // Use the trait

    // Remove public $restitutions;

    protected $listeners = ['restitution-deleted' => 'render']; // Change listener to render

    // Remove public function mount(RestitutionService $service)

    public function delete(RestitutionService $service, Restitution $restitution)
    {
        $service->delete($restitution);
        $this->dispatch('restitution-deleted');
        session()->flash('alert-success', 'Restitution supprimée avec succès.');
        $this->dispatch('datatableUpdated');
        return $this->redirectRoute('restitutions', navigate: true);
    }

    public function render()
    {
        $restitutions = Restitution::with(['adhesion.membre', 'membre', 'user'])->get(); // Fetch all data for client-side DataTables pagination
        return view('livewire.pages.restitutions.view-restitutions', [
            'restitutions' => $restitutions,
        ])->layout('layouts.base', ['title' => 'Liste des Restitutions']);
    }
}