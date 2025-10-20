<?php

namespace App\Livewire\Pages\Seances;

use App\Models\Seance;
use App\Services\SeanceService;
use Livewire\Component;
use Livewire\WithPagination; // Add this trait

class ViewSeances extends Component
{
    use WithPagination; // Use the trait

    // Remove public $seances;

    protected $listeners = ['seance-deleted' => 'render']; // Change listener to render

    // Remove public function mount(SeanceService $seanceService)

    public function delete(SeanceService $seanceService, Seance $seance)
    {
        $seanceService->deleteSeance($seance);
        $this->dispatch('seance-deleted');
        session()->flash('alert-success', 'Séance supprimée avec succès.');
        $this->dispatch('datatableUpdated');
        return $this->redirectRoute('seances', navigate: true);
    }

    public function render()
    {
        $seances = Seance::with(['cycle', 'user'])->withSum('collectes', 'montant')->paginate(10); // Fetch paginated data
        return view('livewire.pages.seances.view-seances', [
            'seances' => $seances,
        ])->layout('layouts.base', ['title' => 'Liste des Séances']);
    }
}