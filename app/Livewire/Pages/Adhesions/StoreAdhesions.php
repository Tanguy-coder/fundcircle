<?php

namespace App\Livewire\Pages\Adhesions;

use App\Http\Requests\StoreAdhesionRequest;
use App\Models\Adhesion;
use App\Services\AdhesionService;
use App\Models\Membre;
use App\Models\Cycle;
use App\Models\Type;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;

class StoreAdhesions extends Component
{
    public ?Adhesion $adhesion = null;
    public bool $isEditMode = false;
    public bool $isMassAdhesionMode = false;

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

    // Properties for mass adhesion
    public $selectedMembers = []; // Stores adhesion data for selected members
    public $selectAll = false;
    public $search = '';

    public function mount($id = null)
    {
        if ($id) {
            $this->adhesion = Adhesion::findOrFail($id);
            $this->isEditMode = true;
            $this->membre_id = $this->adhesion->membre_id;
            $this->type_id = $this->adhesion->type_id;
            $this->cycle_id = $this->adhesion->cycle_id;

            // NOTE IMPORTANTE : Les montants sont formatés ici pour l'affichage
            $this->budjet = number_format($this->adhesion->budjet, 0, ',', ' ');
            $this->mise = number_format($this->adhesion->mise, 0, ',', ' ');

            $this->date_adhesion = $this->adhesion->date_adhesion->format('Y-m-d');
            $this->objectif = $this->adhesion->objectif;
            $this->observaion = $this->adhesion->observaion;
            $this->is_active = $this->adhesion->is_active;
            $this->user_id = $this->adhesion->user_id;
        } else {
            // If no ID, it's either a single creation or mass adhesion
            // We'll assume mass adhesion if the route is 'adhesions.create' and no member_id is pre-selected
            if (request()->routeIs('adhesions.create') && !request()->has('membre_id')) {
                $this->isMassAdhesionMode = true;
                $this->date_adhesion = now()->format('Y-m-d');
            } else { // For single adhesion creation
                $this->date_adhesion = now()->format('Y-m-d');
            }
        }
        $this->user_id = auth()->id();
    }

    // Computed property for filtered members
    #[Computed]
    public function getFilteredMembers()
    {
        if (!$this->isMassAdhesionMode || !$this->cycle_id || !$this->type_id) {
            return collect();
        }

        $query = Membre::where('type_id', $this->type_id)
                       ->whereDoesntHave('adhesions', function ($q) {
                           $q->where('cycle_id', $this->cycle_id);
                       });

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('matricule', 'like', '%' . $this->search . '%')
                  ->orWhere('nom', 'like', '%' . $this->search . '%')
                  ->orWhere('prenom', 'like', '%' . $this->search . '%');
            });
        }

        return $query->get();
    }

    public function updatedCycleId()
    {
        $this->resetMembersAndSelection();
    }

    public function updatedTypeId()
    {
        $this->resetMembersAndSelection();
    }

    public function updatedSearch()
    {
        // No need to reset selection here, just re-filter
    }

    public function resetMembersAndSelection()
    {
        $this->selectedMembers = [];
        $this->selectAll = false;
    }

    public function updatedSelectAll($value)
    {
        $this->selectedMembers = [];
        if ($value) {
            foreach ($this->getFilteredMembers() as $member) {
                $this->selectedMembers[$member->id] = [
                    'budget' => 0,
                    'mise' => 0,
                    'objectif' => null,
                    'is_active' => true,
                ];
            }
        }
    }

    public function store(AdhesionService $adhesionService)
    {
        if ($this->isMassAdhesionMode) {
            // Un-format amounts for mass adhesion
            foreach ($this->selectedMembers as $memberId => $adhesionData) {
                $this->selectedMembers[$memberId]['budget'] = isset($adhesionData['budget']) && is_string($adhesionData['budget']) ? str_replace(' ', '', $adhesionData['budget']) : (isset($adhesionData['budget']) ? $adhesionData['budget'] : null);
                $this->selectedMembers[$memberId]['mise'] = isset($adhesionData['mise']) && is_string($adhesionData['mise']) ? str_replace(' ', '', $adhesionData['mise']) : (isset($adhesionData['mise']) ? $adhesionData['mise'] : null);
            }

            $validated = $this->validate([
                'date_adhesion' => 'required|date',
                'cycle_id' => 'required|exists:cycles,id',
                'type_id' => 'required|exists:types,id',
                'selectedMembers' => 'required|array|min:1',
                'selectedMembers.*.budget' => 'nullable|numeric|min:0',
                'selectedMembers.*.mise' => 'nullable|numeric|min:0',
                'selectedMembers.*.objectif' => 'nullable|string|max:255',
                'selectedMembers.*.is_active' => 'boolean',
            ]);

            try {
                foreach ($this->selectedMembers as $memberId => $adhesionData) {
                    $adhesionService->create([ // Using the original create method
                        'membre_id' => $memberId,
                        'cycle_id' => $this->cycle_id,
                        'type_id' => $this->type_id,
                        'date_adhesion' => $this->date_adhesion,
                        'budjet' => $adhesionData['budget'],
                        'mise' => $adhesionData['mise'],
                        'objectif' => data_get($adhesionData, 'objectif', null),
                        'is_active' => $adhesionData['is_active'],
                        'user_id' => $this->user_id,
                    ]);
                }

                $this->dispatch('alert', type: 'success', message: 'Adhésions de masse enregistrées avec succès.');
                return $this->redirectRoute('adhesions', navigate: true);
            } catch (\Exception $e) {
                $this->dispatch('alert', type: 'error', message: "Erreur lors de l'enregistrement des adhésions: " . $e->getMessage());
            }
        } else {
            // Retrieve type_id from the selected member before validation
            if ($this->membre_id) {
                $membre = Membre::find($this->membre_id);
                if ($membre) {
                    $this->type_id = $membre->type_id;
                }
            }

            $formRequest = new StoreAdhesionRequest();
            $validated = $this->validate($formRequest->rules());

            try {
                if ($this->isEditMode) {
                    $adhesionService->update($this->adhesion, $validated);
                    $this->dispatch('alert', type: 'success', message: 'Adhesion mise à jour avec succès.');
                } else {
                    $adhesionService->create($validated);
                    $this->dispatch('alert', type: 'success', message: 'Adhesion créée avec succès.');
                }
                return $this->redirectRoute('adhesions', navigate: true);
            } catch (\Exception $e) {
                $this->dispatch('alert', type: 'error', message: "Erreur lors de l'enregistrement de l\'adhésion: " . $e->getMessage());
            }
        }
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
