<?php

namespace App\Livewire\Pages\Cycles;

use App\Models\Cycle;
use App\Services\CycleService;
use Livewire\Component;

class ViewCycles extends Component
{
    public $cycles;

    protected $listeners = ['cycle-deleted' => 'mount'];

    protected CycleService $cycleService;

    public function boot(CycleService $cycleService)
    {
        $this->cycleService = $cycleService;
    }

    public function mount()
    {
        $this->cycles = $this->cycleService->getAllCycles();
    }

    public function delete(Cycle $cycle)
    {
        $this->cycleService->deleteCycle($cycle);
        $this->dispatch('cycle-deleted');
        session()->flash('alert-success', 'Cycle supprimé avec succès.');
    }

    public function render()
    {
        return view('livewire.pages.cycles.view-cycles')->layout('layouts.base', ['title' => 'Liste des Cycles']);
    }
}