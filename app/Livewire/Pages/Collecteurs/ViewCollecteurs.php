<?php

namespace App\Livewire\Pages\Collecteurs;

use App\Models\Collecteur;
use App\Services\CollecteurService;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Auth\Access\AuthorizationException;

class ViewCollecteurs extends Component
{
    use WithPagination;

    protected $collecteurService;

    public function boot(CollecteurService $collecteurService)
    {
        $this->collecteurService = $collecteurService;
    }

    public function deleteCollecteur($collecteurId)
    {
        try {
            $collecteur = $this->collecteurService->getCollecteurById($collecteurId);
            if ($collecteur) {
                $this->authorize('delete', $collecteur);
                $this->collecteurService->deleteCollecteur($collecteur);
                session()->flash('alert-success', 'Collecteur supprimé avec succès.');
                $this->dispatch('datatableUpdated');
            } else {
                session()->flash('alert-error', 'Collecteur non trouvé.');
            }
        } catch (AuthorizationException $e) {
            session()->flash('alert-error', 'Vous n\'avez pas la permission de supprimer ce collecteur.');
        }
        return redirect()->route('collecteurs');
    }

    public function render()
    {
        $this->authorize('viewAny', Collecteur::class);
        $collecteurs = Collecteur::with('user')->paginate(10);
        return view('livewire.pages.collecteurs.view-collecteurs', [
            'collecteurs' => $collecteurs,
        ])->layout('layouts.base', ['title' => 'Gestion des Collecteurs']);
    }
}