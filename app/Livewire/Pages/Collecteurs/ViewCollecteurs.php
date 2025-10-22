<?php

namespace App\Livewire\Pages\Collecteurs;

use App\Models\Collecteur;
use App\Services\CollecteurService;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Illuminate\Auth\Access\AuthorizationException;

class ViewCollecteurs extends Component
{
    use WithPagination;

    public $show = false; // 👈 Obligatoire pour le modal
    public $itemIdToDelete;
    public $confirmMessage;


    // Method to open the confirmation modal
    public function confirmDelete($id)
    {
        $collecteur = Collecteur::find($id);
        $this->itemIdToDelete = $id;
        $this->confirmMessage = "Confirmez-vous la suppression du collecteur {$collecteur->nom} {$collecteur->prenom} (ID: {$collecteur->id}, Telephone: {$collecteur->telephone1}) ? Cette action sera irréversible et pourrait engendrer des problèmes de cohérence.";
        $this->show = true; // Show the modal
        $this->dispatch('showBootstrapModal'); // Dispatch event to show modal via JS
    }

    // Method called when deletion is confirmed in the modal
    #[On('deleteConfirmed')]
    public function deleteConfirmed(CollecteurService $collecteurService)
    {
        if ($this->itemIdToDelete) {
            try {
                $collecteur = $collecteurService->getCollecteurById($this->itemIdToDelete);
                if ($collecteur) {
                    $this->authorize('delete', $collecteur);
                    $collecteurService->delete($collecteur);
                    $this->dispatch('alert', type: 'success', message: 'Collecteur supprimé avec succès.');
                } else {
                    $this->dispatch('alert', type: 'error', message: 'Collecteur non trouvé.');
                }
            } catch (AuthorizationException $e) {
                $this->dispatch('alert', type: 'error', message: 'Vous n\'avez pas la permission de supprimer ce collecteur.');
            }
            $this->itemIdToDelete = null; // Reset ID
        }
        $this->show = false; // Hide the modal
        $this->dispatch('hideBootstrapModal'); // Dispatch event to hide modal via JS
    }

    public function render()
    {
        $this->authorize('viewAny', Collecteur::class);
        $collecteurs = Collecteur::with('user')->get();
        return view('livewire.pages.collecteurs.view-collecteurs', [
            'collecteurs' => $collecteurs,
        ])->layout('layouts.base', ['title' => 'Gestion des Collecteurs']);
    }
}
