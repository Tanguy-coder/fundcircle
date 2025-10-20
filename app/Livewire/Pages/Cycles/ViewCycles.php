<?php

namespace App\Livewire\Pages\Cycles;

use App\Models\Cycle;
use App\Services\CycleService;
use Livewire\Component;
use Livewire\WithPagination; // Add this trait

class ViewCycles extends Component
{
    use WithPagination; // Use the trait

    // Remove public $cycles;

    protected $listeners = ['cycle-deleted' => 'render']; // Change listener to render

    protected CycleService $cycleService;

    public function boot(CycleService $cycleService)
    {
        $this->cycleService = $cycleService;
    }

    // Remove public function mount()

    public function delete(Cycle $cycle)
    {
        $this->cycleService->deleteCycle($cycle);
        $this->dispatch('cycle-deleted');
        session()->flash('alert-success', 'Cycle supprimé avec succès.');
        $this->dispatch('datatableUpdated');
    }

    public function render()
    {
        $cycles = Cycle::with('user')->get(); // Fetch all data for client-side DataTables pagination
        return view('livewire.pages.cycles.view-cycles', [
            'cycles' => $cycles,
        ])->layout('layouts.base', ['title' => 'Liste des Cycles']);
    }
}
