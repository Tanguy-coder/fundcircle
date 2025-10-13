<?php

namespace App\Livewire\Pages\Restitutions;

use App\Models\Restitution;
use App\Services\RestitutionService;
use Livewire\Component;

class ViewRestitutions extends Component
{
    public $restitutions;

    protected $listeners = ['restitution-deleted' => 'mount'];

    public function mount(RestitutionService $service)
    {
        $this->restitutions = $service->getAll();
    }

    public function delete(RestitutionService $service, Restitution $restitution)
    {
        $service->delete($restitution);
        $this->dispatch('restitution-deleted');
        session()->flash('alert-success', 'Restitution supprimée avec succès.');
        return $this->redirectRoute('restitutions', navigate: true);
    }

    public function render()
    {
        return view('livewire.pages.restitutions.view-restitutions')->layout('layouts.base', ['title' => 'Liste des Restitutions']);
    }
}
