<?php

namespace App\Livewire\Pages;

use App\Services\DashboardService;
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

    public function mount(DashboardService $dashboardService)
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
    }

    public function render()
    {
        return view('livewire.pages.dashboard')->layout('layouts.base', ['title' => 'Dashboard']);
    }
}
