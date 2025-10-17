<?php

namespace App\Livewire\Pages\Cycles;

use App\Http\Requests\StoreCycleRequest;
use App\Models\Cycle;
use App\Services\CycleService;
use Livewire\Component;

class StoreCycles extends Component
{
    public ?Cycle $cycle = null;
    public bool $isEditMode = false;

    public string $libelle = '';
    public string $date_debut = '';
    public string $date_fin = '';
    public bool $is_active = true;
    public int $user_id;

    protected CycleService $cycleService;

    public function boot(CycleService $cycleService)
    {
        $this->cycleService = $cycleService;
    }

    public function mount($id = null)
    {
        if ($id) {
            $this->cycle = Cycle::findOrFail($id);
            $this->isEditMode = true;
            $this->libelle = $this->cycle->libelle;
            $this->date_debut = $this->cycle->date_debut->format('Y-m-d');
            $this->date_fin = $this->cycle->date_fin->format('Y-m-d');
            $this->is_active = $this->cycle->is_active;
            $this->user_id = $this->cycle->user_id;
        } else {
            $this->date_debut = now()->format('Y-m-d');
            $this->date_fin = now()->format('Y-m-d');
        }
        $this->user_id = auth()->id();
    }

    public function store()
    {
        $request = new StoreCycleRequest();
        $request->cycleIdToIgnore = $this->cycle?->id;

        $validated = $this->validate($request->rules());

        if ($this->isEditMode) {
            $this->cycleService->updateCycle($this->cycle, $validated);
            session()->flash('alert-success', 'Cycle mis à jour avec succès.');
        } else {
            $this->cycleService->createCycle($validated);
            session()->flash('alert-success', 'Cycle créé avec succès.');
        }

        return $this->redirectRoute('cycles', navigate:true);
    }

    public function render()
    {
        return view('livewire.pages.cycles.store-cycles')->layout('layouts.base', ['title' => 'Gestion des Cycles']);
    }
}