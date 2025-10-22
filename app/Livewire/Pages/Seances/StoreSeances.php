<?php

namespace App\Livewire\Pages\Seances;

use App\Http\Requests\StoreSeanceRequest;
use App\Models\Cycle;
use App\Models\Seance;
use App\Services\SeanceService;
use Livewire\Component;

class StoreSeances extends Component
{
    public ?Seance $seance = null;
    public bool $isEditMode = false;

    public ?int $cycle_id = null;
    public string $date = '';
    public bool $is_active = true;
    public ?int $user_id = null;

    public function mount($id = null)
    {
        if ($id) {
            $this->seance = Seance::findOrFail($id);
            $this->isEditMode = true;
            $this->cycle_id = $this->seance->cycle_id;
            $this->date = $this->seance->date->format('Y-m-d');
            $this->is_active = $this->seance->is_active;
        } else {
            $this->date = now()->format('Y-m-d'); // Set default for new seance
        }
        $this->user_id = auth()->id();
    }

    public function store(SeanceService $seanceService)
    {
        $request = new StoreSeanceRequest();
        $validated = $this->validate($request->rules());

        if ($this->isEditMode) {
            $seanceService->update($this->seance, $validated);
            session()->flash('alert-success','Séance mise à jour avec succès.');
        } else {
            $seanceService->create($validated);
            session()->flash('alert-success','Séance créée avec succès.');
        }

        return $this->redirectRoute('seances', navigate: true);
    }

    public function render()
    {
        $cycles = Cycle::where('is_active', true)->get();
        return view('livewire.pages.seances.store-seances', compact('cycles'))
            ->layout('layouts.base', ['title' => 'Gestion des Séances']);
    }
}
