<?php

namespace App\Livewire\Pages\Collectes;

use App\Models\Adhesion;
use App\Models\Collecte;
use App\Models\Collecteur;
use App\Models\CollecteurProg;
use App\Models\Seance;
use App\Models\Type;
use App\Services\CollecteService;
use Livewire\Component;

class StoreCollectes extends Component
{
    public $seance_id;
    public $collecteur_id;
    public $type_id;
    public $adhesions = [];
    public $amounts = [];
    public $collectors = [];
    public $search = '';

    public function save(CollecteService $collecteService)
    {
        // Un-format amounts
        $this->amounts = array_map(function($amount) {
            return is_string($amount) ? str_replace(' ', '', $amount) : $amount;
        }, $this->amounts);

        $this->validate([
            'seance_id' => 'required|exists:seances,id',
            'collecteur_id' => 'required|exists:collecteurs,id',
            'type_id' => 'required|exists:types,id',
            'amounts' => ['required', 'array', function ($attribute, $value, $fail) {
                $filledAmounts = array_filter($value, function($amount) {
                    return !is_null($amount) && is_numeric($amount) && $amount >= 0;
                });

                if (empty($filledAmounts)) {
                    $fail('Vous devez saisir au moins un montant de collecte.');
                }
            }],
        ]);

        $collecteService->saveManyCollectes(
            $this->seance_id,
            $this->collecteur_id,
            auth()->id(),
            $this->amounts,
            $this->adhesions
        );

        session()->flash('alert-success', 'Collectes enregistrées avec succès.');
        return $this->redirectRoute('collectes', navigate: true);
    }

    public function updatedSeanceId()
    {
        $this->reset('collecteur_id', 'adhesions', 'amounts', 'search');
        $this->filterCollectors();
    }

    public function updatedTypeId()
    {
        $this->reset('collecteur_id', 'adhesions', 'amounts', 'search');
        $this->filterCollectors();
    }

    public function updatedCollecteurId()
    {
        $this->filterAdhesions();
    }

    public function updatedSearch()
    {
        $this->filterAdhesions();
    }

    public function filterCollectors()
    {
        $collecteService = app(CollecteService::class);
        $this->collectors = [];
        if ($this->seance_id && $this->type_id) {
            $seance = Seance::find($this->seance_id);
            if ($seance) {
                $this->collectors = $collecteService->getCollectorsForCycleAndType($seance->cycle_id, $this->type_id);

                if ($this->collectors->isEmpty()) {
                    session()->flash('alert-danger', 'Aucun collecteur programmé pour ce type dans ce cycle.');
                }
            }
        }
    }

    public function filterAdhesions()
    {
        $collecteService = app(CollecteService::class);
        $this->adhesions = [];
        $this->amounts = []; // Reset amounts
        if ($this->seance_id && $this->type_id && $this->collecteur_id) {
            $seance = Seance::find($this->seance_id);
            if ($seance) {
                $adhesions = $collecteService->getAdhesionsForCycleAndType($seance->cycle_id, $this->type_id, $this->search);
                $existingCollectes = $collecteService->getExistingCollectes($this->seance_id);

                // Pre-fill amounts
                foreach ($adhesions as $adhesion) {
                    if ($existingCollectes->has($adhesion->id)) {
                        $this->amounts[$adhesion->id] = $existingCollectes->get($adhesion->id);
                    }
                }
                $this->adhesions = $adhesions;

                if ($this->adhesions->isEmpty()) {
                    session()->flash('alert-danger', 'Aucun adhérent trouvé pour ce type dans ce cycle.');
                }
            }
        }
    }

    public function render()
    {
        $seances = Seance::where('is_active', true)->get();
        $types = Type::where('is_active', true)->get();

        return view('livewire.pages.collectes.store-collectes', compact('seances', 'types'))
            ->layout('layouts.base', ['title' => 'Création de Collecte']);
    }
}
