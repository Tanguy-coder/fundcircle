<?php

namespace App\Livewire\Pages\Types;

use App\Models\Type;
use App\Services\TypeService;
use Livewire\Component;
use Livewire\WithPagination;

class ViewTypes extends Component
{
    use WithPagination;

    protected $typeService;

    public function boot(TypeService $typeService)
    {
        $this->typeService = $typeService;
    }

    public function deleteType($typeId)
    {
        $type = $this->typeService->getTypeById($typeId);
        if ($type) {
            $this->authorize('delete', $type);
            $this->typeService->deleteType($type);
            session()->flash('success', 'Ministère supprimé avec succès.');
            $this->dispatch('datatableUpdated');
        } else {
            session()->flash('error', 'Ministère non trouvé.');
        }
        return redirect()->route('types');
    }

    public function render()
    {
        $this->authorize('viewAny', Type::class);
        $types = Type::paginate(10);
        return view('livewire.pages.types.view-types', [
            'types' => $types,
        ])->layout('layouts.base', ['title' => 'Gestion des Ministères']);
    }
}