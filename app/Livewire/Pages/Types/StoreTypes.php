<?php

namespace App\Livewire\Pages\Types;

use App\Http\Requests\StoreTypeRequest;
use App\Models\Type;
use App\Services\TypeService;
use Livewire\Component;

class StoreTypes extends Component
{
    public $typeId;
    public $libelle;
    public bool $is_active = true; // Default to true for creation

    public $isEditMode = false;

    protected $typeService;

    public function boot(TypeService $typeService)
    {
        $this->typeService = $typeService;
    }

    public function mount($id = null)
    {
        if ($id) {
            $this->isEditMode = true;
            $this->typeId = $id;
            $type = $this->typeService->getTypeById($id);
            if ($type) {
                $this->libelle = $type->libelle;
                $this->is_active = $type->is_active; // Populate for edit mode
            }
            $this->authorize('update', $type);
        } else {
            $this->authorize('create', Type::class);
            $this->is_active = true; // Ensure default is true for new types
        }
    }

    public function rules()
    {
        $request = new StoreTypeRequest();
        $rules = $request->rules($this->typeId);
        $rules['is_active'] = ['required', 'boolean']; // Add validation for is_active
        return $rules;
    }

    public function store()
    {
        if ($this->isEditMode) {
            $type = $this->typeService->getTypeById($this->typeId);
            $this->authorize('update', $type);
        } else {
            $this->authorize('create', Type::class);
        }

        $this->validate();

        $data = [
            'libelle' => $this->libelle,
            'is_active' => $this->is_active, // Include is_active in data
        ];

        if ($this->isEditMode) {
            $type = $this->typeService->getTypeById($this->typeId);
            $this->typeService->updateType($type, $data);
            session()->flash('alert-success', 'Ministère mis à jour avec succès.');
        } else {
            $this->typeService->createType($data);
            session()->flash('alert-success', 'Ministère créé avec succès.');
        }

        return $this->redirectRoute('types', navigate: true);
    }

    public function render()
    {
        return view('livewire.pages.types.store-types')->layout('layouts.base', ['title' => 'Gestion des Ministères']);
    }
}
