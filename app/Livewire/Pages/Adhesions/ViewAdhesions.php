<?php

namespace App\Livewire\Pages\Adhesions;

use App\Models\Adhesion;
use App\Models\Cycle;
use App\Models\Membre;
use App\Services\AdhesionService;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination; // Add this trait

class ViewAdhesions extends Component
{
    use WithPagination; // Use the trait

    public $show = false; // 👈 Obligatoire pour le modal
    public $itemIdToDelete;
    public $confirmMessage;

    // The $adhesions property is no longer needed here as it will be fetched in the render method.

    public function mount()
    {
        // Data is now fetched in the render method to ensure it's always fresh.
    }

    // Method to open the confirmation modal
    public function confirmDelete($id)
    {
        $adhesion = Adhesion::with(['membre', 'cycle'])->find($id);
        $this->itemIdToDelete = $id;
        $this->confirmMessage = "Confirmez-vous la suppression de l\ adhéésion du membre {$adhesion->membre->nom} {$adhesion->membre->prenom} (Cycle: {$adhesion->cycle->libelle}) ? Cette action sera irréversible et pourrait engendrer des problèmes de cohérence.";
        $this->show = true; // Show the modal
        $this->dispatch('showBootstrapModal'); // Dispatch event to show modal via JS
    }

    // Method called when deletion is confirmed in the modal
    #[On('deleteConfirmed')]
    public function deleteConfirmed(AdhesionService $adhesionService)
    {
        if ($this->itemIdToDelete) {
            try {
                $adhesion = Adhesion::findOrFail($this->itemIdToDelete);
                $adhesionService->delete($adhesion);
                $this->dispatch('alert', type: 'success', message: 'Adhesion supprimée avec succès.');
            } catch (\Exception $e) {
                $this->dispatch('alert', type: 'error', message: 'Erreur lors de la suppression de l\'adhésion.');
            }
            $this->itemIdToDelete = null; // Reset ID

            // No need to re-fetch adhesions here, render() will do it.
        }
        $this->show = false; // Hide the modal
        $this->dispatch('hideBootstrapModal'); // Dispatch event to hide modal via JS
    }

    public $cycle_id_releve = null;
    public $membres_releve = [];

    // Cette méthode est automatiquement appelée par Livewire lorsque la propriété $cycle_id_releve est mise à jour.
    public function updatedCycleIdReleve($cycleId)
    {
        if (!empty($cycleId)) {
            $this->membres_releve = $this->getMembersByCycle($cycleId);
        } else {
            $this->membres_releve = [];
        }
    }

    public function getMembersByCycle($cycleId)
    {
        if (!$cycleId) {
            return [];
        }

        // Le filtre doit inclure les membres ayant une adhésion dans le cycle,
        // qu'elle soit active ou non, comme précisé par l'utilisateur.
        $members = Membre::whereHas('adhesions', function ($query) use ($cycleId) {
            $query->where('cycle_id', $cycleId); // Supprime le filtre 'is_active'
        })->orderBy('nom')->orderBy('prenom')->get();

        return $members->mapWithKeys(function ($member) {
            return [$member->id => $member->nom . ' ' . $member->prenom];
        });
    }

    public function render()
    {
        $adhesions = Adhesion::with(['membre', 'cycle', 'type'])
            ->withSum('collectes', 'montant')
            ->withSum('restitutions', 'montant')
            ->get();

        $cycles = Cycle::orderBy('date_debut', 'desc')->get();

        return view('livewire.pages.adhesions.view-adhesions', [
            'adhesions' => $adhesions,
            'cycles' => $cycles,
        ])->layout('layouts.base', ['title' => 'Liste des Adhesions']);
    }
}
