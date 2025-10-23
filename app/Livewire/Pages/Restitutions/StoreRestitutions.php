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
    public $montant = null;
    public string $date = '';
    public ?string $details = null;
    public ?int $user_id = null;
    public $cycle_id = null;
    public ?string $membreInfo = null;

    public $withdrawableAmount = null;
    public $totalCotisations = 0;
    public $totalRestitutions = 0;

    protected function rules()
    {
        return [
            'adhesion_id' => ['required', 'integer', 'exists:adhesions,id'],
            'montant' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    if ($this->adhesion_id) {
                        $adhesion = \App\Models\Adhesion::with(['restitutions', 'collectes'])->find($this->adhesion_id);
                        if ($adhesion) {
                            // Calculate total contributions in real-time from the source data
                            $totalContributions = $adhesion->collectes->sum('montant');
                            $countContributions = $adhesion->collectes->count();

                            $restitutionsToSum = $adhesion->restitutions;

                            if ($this->isEditMode) {
                                $currentRestitutionId = $this->restitution->id;
                                $restitutionsToSum = $restitutionsToSum->filter(function ($restitution) use ($currentRestitutionId) {
                                    return $restitution->id != $currentRestitutionId;
                                });
                            }

                            $sumOfPreviousRestitutions = $restitutionsToSum->sum('montant');
                            $countRestitutions = $restitutionsToSum->count();

                            $maxAllowed = $totalContributions - $sumOfPreviousRestitutions;

                            if ($value > $maxAllowed) {
                                $debug = " (Cotisations: {$countContributions} trouvées pour un total de " . number_format($totalContributions) . ". Restitutions: {$countRestitutions} trouvées pour un total de " . number_format($sumOfPreviousRestitutions) . ")";
                                $fail("Le solde restituable (" . number_format($maxAllowed) . ") est insuffisant." . $debug);
                            }
                        }
                    }
                },
            ],
            'date' => ['required', 'date', 'before_or_equal:today'],
            'details' => ['nullable', 'string', 'max:255'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }

    public function mount($id = null)
    {
        if ($id) {
            $this->restitution = Restitution::findOrFail($id);
            $this->isEditMode = true;
            $this->adhesion_id = $this->restitution->adhesion_id;
            $this->montant = number_format($this->restitution->montant, 0, ',', ' '); // Format for display
            $this->date = $this->restitution->date->format('Y-m-d'); // Format for display
            $this->details = $this->restitution->details;
            $this->cycle_id = $this->restitution->adhesion->cycle_id;

            // Set static info for the view
            $membre = $this->restitution->adhesion->membre;
            $this->membreInfo = "{$membre->matricule} | {$membre->nom} {$membre->prenom}";
            $this->calculateWithdrawableAmount();
        } else {
            $this->date = now()->format('Y-m-d'); // Set default for new restitution
        }
        $this->user_id = auth()->id();
    }

    public function store(RestitutionService $service)
    {
        // Un-format the amount before validation
        $this->montant = is_string($this->montant) ? preg_replace('/\s/u', '', $this->montant) : $this->montant;

        $validated = $this->validate();

        if ($this->isEditMode) {
            $service->update($this->restitution, $validated);
            // $this->dispatch('alert', type: 'success', message: 'Restitution mise à jour avec succès.');
            session()->flash('alert-success', 'Restitution mise à jour avec succès.');
        } else {
            $service->create($validated);
            session()->flash('alert-success','Restitution créée avec succès.');
        }

        return $this->redirectRoute('restitutions', navigate: true);
    }

    public function updated($property)
    {
        if ($property === 'cycle_id') {
            $this->reset('adhesion_id');
            $this->resetWithdrawable();
            $this->dispatch('reinit-adhesion-select');
        }
        if ($property === 'adhesion_id') {
            $this->calculateWithdrawableAmount();
        }
    }

    public function calculateWithdrawableAmount()
    {
        $value = $this->adhesion_id;
        if (empty($value)) {
            $this->resetWithdrawable();
            return;
        }

        $adhesion = Adhesion::withSum('collectes', 'montant')
                            ->withSum('restitutions', 'montant')
                            ->find($value);

        if (!$adhesion) {
            $this->resetWithdrawable();
            return;
        }

        $this->totalCotisations = $adhesion->collectes_sum_montant ?? 0;
        $totalRestitutions = $adhesion->restitutions_sum_montant ?? 0;

        if ($this->isEditMode && $this->restitution->adhesion_id == $value) {
            $totalRestitutions -= $this->restitution->getOriginal('montant');
        }

        $this->totalRestitutions = $totalRestitutions;
        $this->withdrawableAmount = $this->totalCotisations - $this->totalRestitutions;
    }
    
    public function resetWithdrawable()
    {
        $this->withdrawableAmount = null;
        $this->totalCotisations = 0;
        $this->totalRestitutions = 0;
    }

    public function render()
    {
        $cycles = Cycle::all();
        $adhesions = collect();

        if ($this->cycle_id) {
            $adhesions = Adhesion::with('membre', 'cycle')
                ->where('cycle_id', $this->cycle_id)
                ->get();
        }

        return view('livewire.pages.restitutions.store-restitutions', compact('adhesions', 'cycles'))
            ->layout('layouts.base', ['title' => 'Gestion des Restitutions']);
    }
}