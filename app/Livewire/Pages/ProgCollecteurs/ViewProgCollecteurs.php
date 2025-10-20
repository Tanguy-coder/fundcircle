<?php

namespace App\Livewire\Pages\ProgCollecteurs;

use App\Models\CollecteurProg;
use App\Services\ProgCollecteurService;
use Livewire\Component;
use Livewire\WithPagination; // Add this trait

class ViewProgCollecteurs extends Component
{
    use WithPagination; // Use the trait

    // Remove public $progs;

    protected $listeners = ['prog-deleted' => 'render']; // Change listener to render

    // Remove public function mount(ProgCollecteurService $service)

    public function delete(ProgCollecteurService $service, CollecteurProg $prog)
    {
        $service->delete($prog);
        $this->dispatch('prog-deleted');
        session()->flash('alert-success', 'Programmation supprimée avec succès.');
        $this->dispatch('datatableUpdated');
        return $this->redirectRoute('prog-collecteurs', navigate: true);
    }

    public function render()
    {
        $progs = CollecteurProg::with(['collecteur', 'type', 'cycle', 'user'])->get(); // Fetch all data for client-side DataTables pagination
        return view('livewire.pages.prog-collecteurs.view-prog-collecteurs', [
            'progs' => $progs,
        ])->layout('layouts.base', ['title' => 'Liste des Programmations']);
    }
}