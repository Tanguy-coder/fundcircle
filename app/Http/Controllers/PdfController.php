<?php

namespace App\Http\Controllers;

use App\Models\Cycle;
use App\Models\Structure;
use App\Models\Collecte;
use App\Models\Type;
use App\Models\Membre;
use App\Models\Seance;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

use Illuminate\Http\Request;

class PdfController extends Controller
{
    public function generateMonthlySheet(Request $request)
    {
        $request->validate([
            'month_year' => 'required|date_format:Y-m',
            'type_id' => 'required|exists:types,id',
            'cycle_id' => 'required|exists:cycles,id',
        ]);

        $date = Carbon::createFromFormat('Y-m', $request->input('month_year'));
        $year = $date->year;
        $month = $date->month;
        $type = Type::findOrFail($request->input('type_id'));

        // Find the cycle by the provided ID
        $cycle = Cycle::findOrFail($request->input('cycle_id'));

        // Optional: You might want to verify that the selected month is within the selected cycle
        $cycleStartDate = new Carbon($cycle->date_debut);
        $cycleEndDate = new Carbon($cycle->date_fin);
        if (!$date->between($cycleStartDate->startOfMonth(), $cycleEndDate->endOfMonth())) {
            return view('pdf.error', ['message' => 'Le mois sélectionné n\'est pas dans la période du cycle choisi.']);
        }

        // Get all seances for the selected month within that cycle
        $seances = Seance::where('cycle_id', $cycle->id)
                         ->whereYear('date', $year)
                         ->whereMonth('date', $month)
                         ->orderBy('date', 'asc')
                         ->get();

        // Get all members for the selected type and cycle
        $membres = Membre::whereHas('adhesions', function ($query) use ($cycle, $type) {
            $query->where('cycle_id', $cycle->id)->where('type_id', $type->id);
        })->orderBy('nom')->orderBy('prenom')->get();

        // Get all collections for these seances and members to build the matrix
        $seanceIds = $seances->pluck('id');
        $membreIds = $membres->pluck('id');

        $collectes = Collecte::whereIn('seance_id', $seanceIds)
                             ->whereIn('membre_id', $membreIds)
                             ->get()
                             ->groupBy('membre_id');

        // Build the main table data
        $mainTableData = $membres->map(function ($membre) use ($collectes, $seances) {
            $memberCollectes = $collectes->get($membre->id, collect())->keyBy('seance_id');
            $rowData = [
                'membre' => $membre,
                'contributions' => [],
                'total' => 0,
            ];
            foreach ($seances as $seance) {
                $montant = $memberCollectes->get($seance->id)->montant ?? 0;
                $rowData['contributions'][$seance->id] = $montant;
                $rowData['total'] += $montant;
            }
            return $rowData;
        });

        // Build the summary table data
        $summaryTableData = $seances->map(function ($seance) {
            $seanceCollectes = Collecte::where('seance_id', $seance->id)->get();
            $collecteur = $seanceCollectes->first()->collecteur ?? null;
            return [
                'date' => $seance->date,
                'collecteur' => $collecteur,
                'effectif' => $seanceCollectes->where('montant', '>', 0)->count(),
                'montant' => $seanceCollectes->sum('montant'),
            ];
        });

        $structure = Structure::first();
        $title = "Collecte du mois de " . $date->format('F Y') . " - " . $type->libelle;

        $data = [
            'title' => $title,
            'structure' => $structure,
            'type' => $type,
            'date' => $date,
            'seances' => $seances,
            'mainTableData' => $mainTableData,
            'summaryTableData' => $summaryTableData,
            'currentDate' => Carbon::now()->format('d/m/Y'),
        ];

        $pdf = Pdf::loadView('pdf.fiche-mensuelle', $data)->setPaper('a4', 'landscape');
        return $pdf->stream(str_replace(' ', '_', $title) . '.pdf');
    }

    public function generateCycleRecap(Cycle $cycle)
    {
        // 1. Define and fetch the demographic types we are interested in
        // Fetch all active types from the database, ordered by libelle
        $demographicTypes = Type::where('is_active', true)->orderBy('libelle')->pluck('id', 'libelle');
        $demographicTypeNames = $demographicTypes->keys()->toArray(); // Get the libelles as an array

        // 2. Get all seance IDs for the cycle
        $seanceIds = $cycle->seances()->pluck('id');

        // 3. The main aggregation query
        $results = Collecte::whereIn('seance_id', $seanceIds)
            ->join('adhesions', 'collectes.adhesion_id', '=', 'adhesions.id')
            ->whereIn('adhesions.type_id', $demographicTypes->values())
            ->join('seances', 'collectes.seance_id', '=', 'seances.id')
            ->selectRaw('
                seances.id as seance_id,
                seances.date as seance_date,
                adhesions.type_id as type_id,
                SUM(collectes.montant) as total_montant,
                COUNT(DISTINCT adhesions.membre_id) as effectif
            ')
            ->groupBy('seances.id', 'seances.date', 'adhesions.type_id')
            ->orderBy('seances.date', 'asc')
            ->get();

        // 4. Process the flat results into a nested structure keyed by seance_id
        $seancesData = [];
        foreach ($results as $result) {
            $seanceId = $result->seance_id;
            if (!isset($seancesData[$seanceId])) {
                $seancesData[$seanceId] = [
                    'date' => new Carbon($result->seance_date),
                    'types' => [],
                    'total' => ['effectif' => 0, 'montant' => 0]
                ];
            }
            $typeName = $demographicTypes->search($result->type_id);
            if ($typeName) {
                $seancesData[$seanceId]['types'][$typeName] = [
                    'effectif' => $result->effectif,
                    'montant' => $result->total_montant,
                ];
                $seancesData[$seanceId]['total']['effectif'] += $result->effectif;
                $seancesData[$seanceId]['total']['montant'] += $result->total_montant;
            }
        }

        // 5. Group seances by month and sort them chronologically
        $monthlyData = collect($seancesData)->groupBy(function ($seance) {
            return $seance['date']->format('F Y'); // e.g., "August 2025"
        })->sortBy(function ($seancesInMonth, $monthYear) {
            // Sort by the actual date of the first seance in the month to ensure chronological order of months
            return $seancesInMonth->first()['date'];
        });

        // Fetch structure data for the header
        $structure = Structure::first();

        // Prepare data for the view
        $title = "Récapitulatif des cotisations du cycle " . $cycle->libelle;
        $currentDate = Carbon::now()->format('d/m/Y');

        $data = [
            'structure' => $structure,
            'cycle' => $cycle,
            'monthlyData' => $monthlyData,
            'demographicTypeNames' => $demographicTypeNames,
            'title' => $title,
            'currentDate' => $currentDate,
        ];

        // Generate PDF
        $pdf = Pdf::loadView('pdf.recap-cycle', $data);
        return $pdf->stream($cycle->libelle . '_recap_cotisations.pdf');
    }

    public function generateReleveCotisation(Request $request)
    {
        set_time_limit(300); // Augmente le temps d'exécution maximal à 5 minutes pour les gros rapports PDF
        $request->validate([
            'cycle_id' => 'required|exists:cycles,id',
            'membre_id' => 'nullable|exists:membres,id',
        ]);

        $cycle = Cycle::findOrFail($request->input('cycle_id'));
        $structure = Structure::first();
        $currentDate = Carbon::now()->format('d/m/Y');

        $query = Membre::whereHas('adhesions', function ($q) use ($cycle) {
            $q->where('cycle_id', $cycle->id);
        })->with([
            'adhesions' => function ($q) use ($cycle) {
                $q->where('cycle_id', $cycle->id);
            },
            'adhesions.collectes.seance',
            'adhesions.collectes.collecteur',
            'adhesions.restitutions',
            'adhesions.type'
        ]);

        if ($request->filled('membre_id')) {
            $membres = $query->where('id', $request->input('membre_id'))->get();
        } else {
            $membres = $query->orderBy('nom')->orderBy('prenom')->get();
        }

        if ($membres->isEmpty()) {
            // Handle case where no members are found
            return view('pdf.error', ['message' => 'Aucun membre trouvé pour ce cycle ou cette sélection.']);
        }

        $pdf = Pdf::loadView('pdf.releve-cotisation', [
            'structure' => $structure,
            'cycle' => $cycle,
            'adhesions' => $membres, // Pass all members to the view, but key it as 'adhesions'
            'currentDate' => $currentDate,
        ]);

        // Set paper to A4 portrait by default, can be changed in the view if needed
        $pdf->setPaper('a4', 'portrait');

        $filename = 'Releve_Cotisations_' . $cycle->libelle;
        if ($request->filled('membre_id')) {
            $membre = $membres->first();
            $filename .= '_' . $membre->nom . '_' . $membre->prenom;
        }
        $filename .= '.pdf';

        return $pdf->stream(str_replace(' ', '_', $filename));
    }
}
