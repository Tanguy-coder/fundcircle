<?php

namespace App\Livewire\Pages\Seances;

use App\Models\Seance;
use App\Services\SeanceService;
use Livewire\Component;

class ViewSeances extends Component
{
    public $seances;

    protected $listeners = ['seance-deleted' => 'mount'];

    public function mount(SeanceService $seanceService)
    {
        $this->seances = $seanceService->getAllSeances();
    }

    public function delete(SeanceService $seanceService, Seance $seance)
    {
        $seanceService->deleteSeance($seance);
        $this->dispatch('seance-deleted');
        session()->flash('alert-success', 'Séance supprimée avec succès.');
        return $this->redirectRoute('seances', navigate: true);
    }

    public function render()
    {
        return view('livewire.pages.seances.view-seances')->layout('layouts.base', ['title' => 'Liste des Séances']);
    }
}
