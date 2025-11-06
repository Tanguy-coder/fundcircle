<?php

namespace App\Livewire\Pages\Collectes;

use App\Models\Seance;
use App\Models\Type;
use App\Services\CollecteService;
use Illuminate\Support\Collection;
use Livewire\Component;

class VerifyCollectes extends Component
{
    public $seance_id;
    public $type_id;
    public $search = '';

    public $seances = [];
    public $types = [];

    public Collection $collectes;
    public array $amounts = [];
    public array $enabledFields = [];

    public function mount()
    {
        $this->seances = Seance::where('is_active', true)->get();
        $this->types = Type::where('is_active', true)->get();
        $this->collectes = collect(); // Initialiser comme une collection vide
    }

    public function updatedSeanceId() { $this->loadCollectes(); }
    public function updatedTypeId() { $this->loadCollectes(); }
    public function updatedSearch() { $this->loadCollectes(); }

    public function loadCollectes()
    {
        $this->reset('enabledFields');

        if (!$this->seance_id || !$this->type_id) {
            $this->collectes = collect();
            $this->amounts = [];
            return;
        }

        $collecteService = app(CollecteService::class);
        $this->collectes = $collecteService->getCollectesForVerification($this->seance_id, $this->type_id, $this->search);

        $this->amounts = $this->collectes->mapWithKeys(function ($collecte) {
            return [$collecte->id => number_format($collecte->montant, 0, ',', ' ')];
        })->toArray();

        if ($this->collectes->isEmpty()) {
            $this->dispatch('alert', type: 'info', message: 'Aucune collecte ne correspond à ces critères.');
        }
    }

    public function enableField(int $collecteId)
    {
        $this->enabledFields[$collecteId] = true;
        $this->dispatch('focus-input', id: $collecteId);
    }

    public function save(CollecteService $collecteService)
    {
        $this->validate([
            'seance_id' => 'required',
            'type_id' => 'required',
        ]);

        // Un-format amounts before saving
        $unformattedAmounts = array_map(function($amount) {
            return is_string($amount) ? str_replace(' ', '', $amount) : $amount;
        }, $this->amounts);

        $originalCollectes = $this->collectes->keyBy('id');
        $updatesCount = 0;

        foreach ($unformattedAmounts as $collecteId => $amount) {
            // Vérifier si le champ était activé et si le montant a changé
            if (!empty($this->enabledFields[$collecteId]) && isset($originalCollectes[$collecteId])) {
                if ((float)$originalCollectes[$collecteId]->montant != (float)$amount) {
                    if (is_numeric($amount) && $amount >= 0) {
                        $collecteService->updateAmount($collecteId, $amount);
                        $updatesCount++;
                    }
                }
            }
        }

        if ($updatesCount > 0) {
            $this->dispatch('alert', type: 'success', message: $updatesCount . ' collecte(s) mise(s) à jour avec succès.');
        } else {
            $this->dispatch('alert', type: 'info', message: 'Aucune modification n\'a été enregistrée.');
        }

        // Recharger les données pour refléter les changements et désactiver les champs
        $this->loadCollectes();
    }

    public function render()
    {
        return view('livewire.pages.collectes.verify-collectes')
            ->layout('layouts.base', ['title' => 'Vérification des Collectes']);
    }
}