<?php

namespace App\Livewire\Pages\Restitutions;

use App\Http\Requests\StoreRestitutionRequest;
use App\Models\Adhesion;
use App\Models\Cycle;
use App\Models\Restitution;
use App\Services\RestitutionService;
use Livewire\Component;

class StoreRestitutions extends Component
{
    public ?Restitution $restitution = null;
    public bool $isEditMode = false;
    public ?int $adhesion_id = null;
    public ?float $montant = null;
    public string $date_restitution = '';
    public ?string $observation = null;
    public ?int $user_id = null;
    public $cycle_id = null;
    public $adhesions = [];


    public function mount($id = null)
    {
        if ($id) {
            $this->restitution = Restitution::findOrFail($id);
            $this->isEditMode = true;
            $this->adhesion_id = $this->restitution->adhesion_id;
            $this->montant = $this->restitution->montant;
            $this->date_restitution = $this->restitution->date_restitution;
            $this->observation = $this->restitution->observation;
            $this->cycle_id = $this->restitution->adhesion->cycle_id;
        }
        $this->user_id = auth()->id();
    }

    public function getAdhesions(){

        if (!$this->cycle_id) return collect();
        $this->adhesions= Adhesion::with('membre', 'cycle')
            ->where('cycle_id', $this->cycle_id)
            ->get();

        

    }

    public function store(RestitutionService $service)
    {
        $request = new StoreRestitutionRequest();
        $request->restitutionIdToIgnore = $this->restitution?->id;

        $validated = $this->validate($request->rules());

        if ($this->isEditMode) {
            $service->update($this->restitution, $validated);
            session()->flash('alert-success', 'Restitution mise à jour avec succès.');
        } else {
            $service->create($validated);
            session()->flash('alert-success', 'Restitution créée avec succès.');
        }

        return $this->redirectRoute('restitutions', navigate: true);
    }

    public function render()
    {
        $cycles = Cycle::all();
        $adhesions = collect();

        if ($this->cycle_id) {
            $adhesions = Adhesion::with('membre', 'cycle')
                ->where('cycle_id', $this->cycle_id)
                ->where('is_active', false)
                ->get();
        }

        return view('livewire.pages.restitutions.store-restitutions', compact('adhesions', 'cycles'))
            ->layout('layouts.base', ['title' => 'Gestion des Restitutions']);
    }
}
