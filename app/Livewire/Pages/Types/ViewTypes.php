<?php

namespace App\Livewire\Pages\Types;

use App\Models\Type;
use App\Services\TypeService;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;

class ViewTypes extends Component
{
    use WithPagination;

    public $show = false; // 👈 Obligatoire pour le modal
    public $itemIdToDelete; // To store the ID of the item to delete
    public $confirmMessage; // To store the message for the modal
    public $types; // Public property to hold the list of types


    public function mount()
    {
        $this->authorize('viewAny', Type::class);
        $this->types = Type::get();
    }

    // Method to open the confirmation modal
    public function confirmDelete($id)
    {
        $type = Type::find($id);
        $this->itemIdToDelete = $id;
        $this->confirmMessage = "Confirmez-vous la suppression du ministère {$type->libelle} ? Cette action sera irréversible et pourrait engendrer des problèmes de cohérence.";
        $this->show = true; // Show the modal
        $this->dispatch('showBootstrapModal'); // Dispatch event to show modal via JS
    }

    // Method called when deletion is confirmed in the modal
    #[On('deleteConfirmed')]
    public function deleteConfirmed(TypeService $typeService)
    {
        if ($this->itemIdToDelete) {
            $type = $typeService->getTypeById($this->itemIdToDelete);
            if ($type) {
                try {
                    $this->authorize('delete', $type);
                    $typeService->delete($type);
                    $this->dispatch('alert', type: 'success', message: 'Ministère supprimé avec succès.');
                } catch (\Exception $e) {
                    $this->dispatch('alert', type: 'error', message: 'Erreur lors de la suppression du ministère.');
                }
            } else {
                $this->dispatch('alert', type: 'error', message: 'Ministère non trouvé.');
            }
            $this->itemIdToDelete = null; // Réinitialiser l'ID

            // Recharger les types pour mettre à jour la liste
            $this->types = Type::get();
        }
        $this->show = false; // Hide the modal
        $this->dispatch('hideBootstrapModal'); // Dispatch event to hide modal via JS
    }

    public function render()
    {
        $this->authorize('viewAny', Type::class); // Garder l'autorisation ici
        return view('livewire.pages.types.view-types', [
            'types' => $this->types, // Utiliser la propriété publique
        ])->layout('layouts.base', ['title' => 'Gestion des Ministères']);
    }
}
