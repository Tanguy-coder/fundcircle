<?php

namespace App\Livewire\Pages\ProgCollecteurs;

use App\Models\CollecteurProg;
use App\Services\ProgCollecteurService;
use Livewire\Component;

class ViewProgCollecteurs extends Component
{
    public $progs;

    protected $listeners = ['prog-deleted' => 'mount'];

    public function mount(ProgCollecteurService $service)
    {
        $this->progs = $service->getAll();
    }

    public function delete(ProgCollecteurService $service, CollecteurProg $prog)
    {
        $service->delete($prog);
        $this->dispatch('prog-deleted');
        session()->flash('alert-success', 'Programmation supprimée avec succès.');
        return $this->redirectRoute('prog-collecteurs', navigate: true);
    }

    public function render()
    {
        return view('livewire.pages.prog-collecteurs.view-prog-collecteurs')->layout('layouts.base', ['title' => 'Liste des Programmations']);
    }
}
