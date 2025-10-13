<?php

namespace App\Livewire\Pages\Adhesions;

use App\Http\Requests\StoreAdhesionRequest;
use App\Models\Adhesion;
use App\Services\AdhesionService;
use App\Models\Membre;
use App\Models\Cycle;
use App\Models\Type;
use Livewire\Component;

class StoreAdhesions extends Component
{
    public ?Adhesion $adhesion = null;
    public bool $isEditMode = false;

    public ?int $membre_id = null;
    public ?int $type_id = null;
    public ?int $cycle_id = null;
    public ?string $budjet = null;
    public ?string $mise = null;
    public string $date_adhesion = '';
    public ?string $objectif = null;
    public ?string $observaion = null;
    public bool $is_active = true;
    public ?int $user_id = null;

    public function mount($id = null)
    {
        if ($id) {
            $this->adhesion = Adhesion::findOrFail($id);
            $this->isEditMode = true;
            $this->membre_id = $this->adhesion->membre_id;
            $this->type_id = $this->adhesion->type_id;
            $this->cycle_id = $this->adhesion->cycle_id;
            $this->budjet = $this->adhesion->budjet;
            $this->mise = $this->adhesion->mise;
            $this->date_adhesion = $this->adhesion->date_adhesion;
            $this->objectif = $this->adhesion->objectif;
            $this->observaion = $this->adhesion->observaion;
            $this->is_active = $this->adhesion->is_active;
            $this->user_id = $this->adhesion->user_id;
        }
        $this->user_id = auth()->id();
    }

    public function store(AdhesionService $adhesionService)
    {
        $request = new StoreAdhesionRequest();

        // Retrieve type_id from the selected member before validation
        if ($this->membre_id) {
            $membre = Membre::find($this->membre_id);
            if ($membre) {
                $this->type_id = $membre->type_id;
            }
        }

        $validated = $this->validate($request->rules());

        if ($this->isEditMode) {
            $adhesionService->update($this->adhesion, $validated);
            session()->flash('alert-success', 'Adhesion mise à jour avec succès.');
        } else {
            $adhesionService->create($validated);
            session()->flash('alert-success', 'Adhesion créée avec succès.');
        }

        return $this->redirectRoute('adhesions', navigate: true);
    }

    public function render()
    {
        $membres = Membre::where('is_active', true)->get();
        $types = Type::where('is_active', true)->get();
        $cycles = Cycle::where('is_active', true)->get();

        return view('livewire.pages.adhesions.store-adhesions', compact('membres', 'types', 'cycles'))
            ->layout('layouts.base', ['title' => 'Gestion des Adhesions']);
    }
}
