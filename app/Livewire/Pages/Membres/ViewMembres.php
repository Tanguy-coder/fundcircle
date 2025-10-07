<?php

namespace App\Livewire\Pages\Membres;

use App\Models\Membre;
use App\Services\MembreService;
use Livewire\Component;

class ViewMembres extends Component
{
    public $membres;

    protected $listeners = ['membre-deleted' => 'mount'];

    public function mount(MembreService $membreService)
    {
        $this->membres = $membreService->getAllMembres();
    }

    public function delete(MembreService $membreService, Membre $membre)
    {
        $membreService->deleteMembre($membre);
        $this->dispatch('membre-deleted');
        session()->flash('alert-success', 'Membre supprimé avec succès.');
    }

    public function render()
    {
        return view('livewire.pages.membres.view-membres')->layout('layouts.base', ['title' => 'Liste des Membres']);
    }
}
