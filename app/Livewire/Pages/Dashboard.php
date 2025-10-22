<?php

namespace App\Livewire\Pages;

use App\Models\Seance;
use App\Models\Cycle;
use App\Services\SeanceService;
use App\Services\CycleService;
use Livewire\Component;

class Dashboard extends Component
{
    public $totalMembres;
    public $totalCycles;
    public $totalCollectes;
    public $totalUsers;
    public $openSeances;
    public $ongoingCycles;
    public $membresByType;
    public $latestActivities;
    public $montantCotiseCyclesEnCours;
    public $collectionsByType;
    public $restitutionsByType;
    public $chartLabels;

    // New properties for session notifications
    public $seancesToClose = [];
    public $seancesClosingSoon = [];
    public $selectedSeancesToClose = [];
    public $selectAllSeancesToClose = false;

    // New properties for cycle notifications
    public $cyclesToClose = [];
    public $cyclesClosingSoon = [];
    public $selectedCyclesToClose = [];
    public $selectAllCyclesToClose = false;

    protected SeanceService $seanceService;
    protected CycleService $cycleService;

    public function boot(SeanceService $seanceService, CycleService $cycleService)
    {
        $this->seanceService = $seanceService;
        $this->cycleService = $cycleService;
    }

    public function mount(\App\Services\DashboardService $dashboardService)
    {
        $data = $dashboardService->getData();

        $this->totalMembres = $data['totalMembres'];
        $this->totalCycles = $data['totalCycles'];
        $this->totalCollectes = $data['totalCollectes'];
        $this->totalUsers = $data['totalUsers'];
        $this->openSeances = $data['openSeances'];
        $this->ongoingCycles = $data['ongoingCycles'];
        $this->membresByType = $data['membresByType'];
        $this->latestActivities = $data['latestActivities'];
        $this->montantCotiseCyclesEnCours = $data['montantCotiseCyclesEnCours'];
        $this->chartLabels = $data['chartLabels'];
        $this->collectionsByType = $data['collectionsByType'];
        $this->restitutionsByType = $data['restitutionsByType'];

        $this->loadSeanceNotifications();
        $this->loadCycleNotifications();
    }

    private function loadSeanceNotifications()
    {
        $today = now()->startOfDay();
        $fiveDaysFromNow = now()->addDays(5)->endOfDay();

        $this->seancesToClose = Seance::where('is_active', true)
            ->where('date', '<=', $today->format('Y-m-d'))
            ->with('cycle')
            ->get();

        $this->seancesClosingSoon = Seance::where('is_active', true)
            ->where('date', '>', $today->format('Y-m-d'))
            ->where('date', '<=', $fiveDaysFromNow->format('Y-m-d'))
            ->with('cycle')
            ->get();
    }

    private function loadCycleNotifications()
    {
        $today = now()->startOfDay();
        $fiveDaysFromNow = now()->addDays(5)->endOfDay();

        $this->cyclesToClose = Cycle::where('is_active', true)
            ->where('date_fin', '<=', $today->format('Y-m-d'))
            ->get();

        $this->cyclesClosingSoon = Cycle::where('is_active', true)
            ->where('date_fin', '>', $today->format('Y-m-d'))
            ->where('date_fin', '<=', $fiveDaysFromNow->format('Y-m-d'))
            ->get();
    }

    public function updatedSelectAllSeancesToClose($value)
    {
        $this->selectedSeancesToClose = [];
        if ($value) {
            foreach ($this->seancesToClose as $seance) {
                $this->selectedSeancesToClose[] = $seance->id;
            }
            foreach ($this->seancesClosingSoon as $seance) {
                $this->selectedSeancesToClose[] = $seance->id;
            }
        }
    }

    public function closeSeance($seanceId)
    {
        try {
            $seance = Seance::findOrFail($seanceId);
            $this->seanceService->updateSeance($seance, ['is_active' => false]);
            $this->dispatch('alert', type: 'success', message: 'Séance fermée avec succès.');
            $this->loadSeanceNotifications(); // Refresh the list
        } catch (\Exception $e) {
            $this->dispatch('alert', type: 'danger', message: "Erreur lors de la fermeture de la séance: " . $e->getMessage());
        }
    }

    public function closeSelectedSeances()
    {
        if (empty($this->selectedSeancesToClose)) {
            $this->dispatch('alert', type: 'danger', message: "Aucune séance sélectionnée à fermer.");
            return;
        }

        try {
            foreach ($this->selectedSeancesToClose as $seanceId) {
                $seance = Seance::findOrFail($seanceId);
                $this->seanceService->updateSeance($seance, ['is_active' => false]);
            }
            $this->dispatch('alert', type: 'success', message: 'Séances sélectionnées fermées avec succès.');
            $this->selectedSeancesToClose = []; // Clear selection
            $this->selectAllSeancesToClose = false;
            $this->loadSeanceNotifications(); // Refresh the list
        } catch (\Exception $e) {
            $this->dispatch('alert', type: 'danger', message: "Erreur lors de la fermeture des séances: " . $e->getMessage());
        }
    }

    public function updatedSelectAllCyclesToClose($value)
    {
        $this->selectedCyclesToClose = [];
        if ($value) {
            foreach ($this->cyclesToClose as $cycle) {
                $this->selectedCyclesToClose[] = $cycle->id;
            }
            foreach ($this->cyclesClosingSoon as $cycle) {
                $this->selectedCyclesToClose[] = $cycle->id;
            }
        }
    }

    public function closeCycle($cycleId)
    {
        try {
            $cycle = Cycle::findOrFail($cycleId);
            $this->cycleService->updateCycle($cycle, ['is_active' => false]);
            $this->dispatch('alert', type: 'success', message: 'Cycle fermé avec succès.');
            $this->loadCycleNotifications(); // Refresh the list
        } catch (\Exception $e) {
            $this->dispatch('alert', type: 'danger', message: "Erreur lors de la fermeture du cycle: " . $e->getMessage());
        }
    }

    public function closeSelectedCycles()
    {
        if (empty($this->selectedCyclesToClose)) {
            $this->dispatch('alert', type: 'danger', message: "Aucun cycle sélectionné à fermer.");
            return;
        }

        try {
            foreach ($this->selectedCyclesToClose as $cycleId) {
                $cycle = Cycle::findOrFail($cycleId);
                $this->cycleService->updateCycle($cycle, ['is_active' => false]);
            }
            $this->dispatch('alert', type: 'success', message: 'Cycles sélectionnés fermés avec succès.');
            $this->selectedCyclesToClose = []; // Clear selection
            $this->selectAllCyclesToClose = false;
            $this->loadCycleNotifications(); // Refresh the list
        } catch (\Exception $e) {
            $this->dispatch('alert', type: 'danger', message: "Erreur lors de la fermeture des cycles: " . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.pages.dashboard')->layout('layouts.base', ['title' => 'Dashboard']);
    }
}
