<?php

namespace App\Services;

use App\Models\ActionLog;
use App\Models\Collecte;
use App\Models\Cycle;
use App\Models\Membre;
use App\Models\Restitution;
use App\Models\Seance;
use App\Models\Type;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getData(): array
    {
        $totalMembres = Membre::count();
        $totalCycles = Cycle::count();
        $totalCollectes = Collecte::count();
        $totalUsers = User::count();
        $openSeances = Seance::where('is_active', true)->count();
        $ongoingCycles = Cycle::where('is_active', true)->where('date_debut', '<=', now())->where('date_fin', '>=', now())->count();

        $membresByType = Membre::join('types', 'membres.type_id', '=', 'types.id')
            ->select('types.libelle', DB::raw('count(*) as total'))
            ->groupBy('types.libelle')
            ->get();

        $latestActivities = ActionLog::latest()->take(5)->get();

        $ongoingCycleIds = Cycle::where('is_active', true)->where('date_debut', '<=', now())->where('date_fin', '>=', now())->pluck('id');
        $seanceIds = Seance::whereIn('cycle_id', $ongoingCycleIds)->pluck('id');
        $montantCotiseCyclesEnCours = Collecte::whereIn('seance_id', $seanceIds)->sum('montant');

        $chartLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $chartLabels[] = now()->subMonths($i)->format('M');
        }

        $types = Type::all();
        $collectionsData = [];
        $restitutionsData = [];

        foreach ($types as $type) {
            $collections = [];
            $restitutions = [];
            for ($i = 5; $i >= 0; $i--) {
                $date = now()->subMonths($i);

                $collections[] = Collecte::whereHas('membre', function ($query) use ($type) {
                    $query->where('type_id', $type->id);
                })
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('montant');

                $restitutions[] = Restitution::whereHas('membre', function ($query) use ($type) {
                    $query->where('type_id', $type->id);
                })
                ->whereYear('date', $date->year)
                ->whereMonth('date', $date->month)
                ->sum('montant');
            }
            $collectionsData[] = [
                'label' => $type->libelle,
                'data' => $collections,
                'backgroundColor' => $this->randomColor(),
            ];
            $restitutionsData[] = [
                'label' => $type->libelle,
                'data' => $restitutions,
                'backgroundColor' => $this->randomColor(),
            ];
        }

        $collectionsByType = ['datasets' => $collectionsData];
        $restitutionsByType = ['datasets' => $restitutionsData];

        return [
            'totalMembres' => $totalMembres,
            'totalCycles' => $totalCycles,
            'totalCollectes' => $totalCollectes,
            'totalUsers' => $totalUsers,
            'openSeances' => $openSeances,
            'ongoingCycles' => $ongoingCycles,
            'membresByType' => $membresByType,
            'latestActivities' => $latestActivities,
            'montantCotiseCyclesEnCours' => $montantCotiseCyclesEnCours,
            'chartLabels' => $chartLabels,
            'collectionsByType' => $collectionsByType,
            'restitutionsByType' => $restitutionsByType,
        ];
    }

    private function randomColor(): string
    {
        return sprintf('#%06X', mt_rand(0, 0xFFFFFF));
    }
}
