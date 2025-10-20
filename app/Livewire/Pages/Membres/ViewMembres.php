<?php

namespace App\Livewire\Pages\Membres;

use App\Models\Membre;
use App\Services\MembreService;
use Livewire\Component;
use Livewire\WithPagination; // Add this trait

class ViewMembres extends Component
{
    use WithPagination; // Use the trait

    // Remove public $membres;

    protected $listeners = ['membre-deleted' => 'render']; // Change listener to render

    // Remove public function mount(MembreService $membreService)

    public function delete(MembreService $membreService, Membre $membre)
    {
        $membreService->deleteMembre($membre);
        $this->dispatch('membre-deleted');
        session()->flash('alert-success', 'Membre supprimé avec succès.');
        $this->dispatch('datatableUpdated');
    }

    public function render()
    {
        $membres = Membre::with(['tuteur', 'type'])->get(); // Fetch all data for client-side DataTables pagination
        return view('livewire.pages.membres.view-membres', [
            'membres' => $membres,
        ])->layout('layouts.base', ['title' => 'Liste des Membres']);
    }
}