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

    public $seances = [];
    public $types = [];

    public ?Collecte $collecteInstance = null;
    public string $pageTitle = 'Enregistrement des Collectes';


    public function mount(CollecteService $collecteService, $id = null)
    {
        if ($id) {
            $collecte = Collecte::find($id);
            if ($collecte) {
                $this->collecteInstance = $collecte;
                $this->pageTitle = 'Modification de la Collecte';

                // Pré-remplir les champs
                $this->seance_id = $collecte->seance_id;
                $this->type_id = $collecte->adhesion->type_id;
                $this->collecteur_id = $collecte->collecteur_id;

                // Charger la liste des collecteurs pour ce cycle/type
                $this->collectors = $collecteService->getCollectorsForCycleAndType($collecte->adhesion->cycle_id, $this->type_id);

                // Charger l'adhérent unique et son montant
                $this->adhesions = collect([$collecte->adhesion]);
                $this->amounts[$collecte->adhesion_id] = number_format($collecte->montant, 0, ',', ' ');
            }
        } else {
            // Mode création : charger les listes pour les selects
            $this->pageTitle = 'Enregistrement des Collectes';
            $this->seances = Seance::where('is_active', true)->get();
            $this->types = Type::where('is_active', true)->get();
        }
    }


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
        $this->resetAndFilterCollectors();
    }

    public function updatedTypeId()
    {
        $this->resetAndFilterCollectors();
    }

    private function resetAndFilterCollectors()
    {
        if ($this->collecteInstance) return; // Ne pas exécuter en mode édition
        $this->reset('collecteur_id', 'adhesions', 'amounts', 'search');
        $this->filterCollectors();
    }


    public function updatedCollecteurId()
    {
        if ($this->collecteInstance) return; // Ne pas exécuter en mode édition
        $this->filterAdhesions();
    }

    public function updatedSearch()
    {
        if ($this->collecteInstance) return; // Ne pas exécuter en mode édition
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
                    $this->dispatch('alert', type: 'danger', message: 'Aucun collecteur programmé pour ce ministère dans ce cycle.');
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
                // On récupère uniquement les adhérents n'ayant pas encore cotisé pour cette séance
                $adhesions = $collecteService->getAdhesionsForCycleAndType($seance->cycle_id, $this->type_id, $this->search, $this->seance_id);

                $this->adhesions = $adhesions;

                if ($this->adhesions->isEmpty()) {
                    $this->dispatch('alert', type: 'danger', message: 'Aucun adhérent à collecter pour ces critères (soit aucun trouvé, soit tous ont déjà cotisé).');
                }
            }
        }
    }

    public function render()
    {
        return view('livewire.pages.collectes.store-collectes')
            ->layout('layouts.base', ['title' => $this->pageTitle]);
    }
}
