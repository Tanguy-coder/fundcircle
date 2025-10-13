<?php

namespace App\Livewire\Pages\ProgCollecteurs;

use App\Http\Requests\StoreProgCollecteurRequest;
use App\Models\Collecteur;
use App\Models\CollecteurProg;
use App\Models\Cycle;
use App\Models\Type;
use App\Services\ProgCollecteurService;
use Livewire\Component;

class StoreProgCollecteurs extends Component
{
    public ?CollecteurProg $prog = null;
    public bool $isEditMode = false;

    public ?int $collecteur_id = null;
    public ?int $type_id = null;
    public ?int $cycle_id = null;
    public ?int $user_id = null;

    public function mount($id = null)
    {
        if ($id) {
            $this->prog = CollecteurProg::findOrFail($id);
            $this->isEditMode = true;
            $this->collecteur_id = $this->prog->collecteur_id;
            $this->type_id = $this->prog->type_id;
            $this->cycle_id = $this->prog->cycle_id;
        }
        $this->user_id = auth()->id();
    }

    public function store(ProgCollecteurService $service)
    {
        $request = new StoreProgCollecteurRequest();
        $request->progCollecteurIdToIgnore = $this->prog?->id;

        $validated = $this->validate($request->rules());

        if ($this->isEditMode) {
            $service->update($this->prog, $validated);
            session()->flash('alert-success', 'Programmation mise à jour avec succès.');
        } else {
            $service->create($validated);
            session()->flash('alert-success', 'Programmation créée avec succès.');
        }

        return $this->redirectRoute('prog-collecteurs', navigate: true);
    }

    public function render()
    {
        $collecteurs = Collecteur::where('is_active', true)->get();
        $types = Type::where('is_active', true)->get();
        $cycles = Cycle::where('is_active', true)->get();
        return view('livewire.pages.prog-collecteurs.store-prog-collecteurs', compact('collecteurs', 'types', 'cycles'))
            ->layout('layouts.base', ['title' => 'Programmation des Collecteurs']);
    }
}
