<?php

namespace App\Services;

use App\Models\Collecte;

use App\Models\Collecteur;

use App\Models\CollecteurProg;

use App\Models\Adhesion;

use Illuminate\Support\Facades\DB;



class CollecteService

{

    public function getAll()

    {

        return Collecte::with(['adhesion.membre', 'membre', 'collecteur', 'seance', 'user'])->get();

    }



    public function create(array $data)

    {

        return Collecte::create($data);

    }



    public function saveManyCollectes(int $seanceId, int $collecteurId, int $userId, array $amounts, iterable $adherents)

    {

        DB::transaction(function () use ($seanceId, $collecteurId, $userId, $amounts, $adherents) {

            foreach ($adherents as $adhesion) {

                $montant = $amounts[$adhesion->id] ?? null;



                if (is_numeric($montant) && $montant >= 0) {

                                        Collecte::updateOrCreate(

                                            [

                                                'seance_id'   => $seanceId,

                                                'adhesion_id' => $adhesion->id,

                                            ],

                                            [

                                                'membre_id'     => $adhesion->membre_id,

                                                'collecteur_id' => $collecteurId,

                                                'user_id'       => $userId,

                                                'montant'       => $montant,

                                            ]

                                        );

                }

            }

        });

    }





    public function update(Collecte $collecte, array $data)

    {

        $collecte->update($data);

        return $collecte;

    }



    public function delete(Collecte $collecte)

    {

        $collecte->delete();

    }



    public function getCollectorsForCycleAndType(int $cycle_id, int $type_id)

    {

        $collecteurIds = CollecteurProg::where('cycle_id', $cycle_id)

            ->where('type_id', $type_id)

            ->pluck('collecteur_id');



        return Collecteur::whereIn('id', $collecteurIds)

            ->where('is_active', true)

            ->get();

    }



    public function getAdhesionsForCycleAndType(int $cycle_id, int $type_id, ?string $search = null, ?int $seance_id = null)

    {

        $query = Adhesion::with('membre', 'type')

            ->where('cycle_id', $cycle_id)

            ->where('type_id', $type_id)

            ->where('is_active', true);



        // Exclude members who have already contributed for the given seance
        if ($seance_id) {
            $query->whereDoesntHave('collectes', function ($q) use ($seance_id) {
                $q->where('seance_id', $seance_id);
            });
        }

        if (!empty($search)) {

            $query->whereHas('membre', function ($q) use ($search) {

                $q->where('nom', 'like', '%'.$search.'%')

                  ->orWhere('prenom', 'like', '%'.$search.'%')

                  ->orWhere('matricule', 'like', '%'.$search.'%');

            });

        }



        return $query->get();

    }



    public function getExistingCollectes(int $seance_id)

    {

        return Collecte::where('seance_id', $seance_id)

                       ->pluck('montant', 'adhesion_id');

    }

}
