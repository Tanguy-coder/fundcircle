<?php

namespace App\Livewire\Settings;

use App\Models\Structure;
use App\Http\Requests\StoreStructureRequest;
use App\Services\StructureService;
use Livewire\Component;
use Livewire\WithFileUploads;

class StructureForm extends Component
{
    use WithFileUploads;

    // Champs du formulaire
    public $nom;
    public $email;
    public $telephone1;
    public $telephone2;
    public $siteweb;
    public $adresse;
    public $devise;
    public $logo; // Chemin du logo existant

    /** @var \Illuminate\Http\UploadedFile|null */
    public $newLogo = null; // Pour le nouveau logo

    public function mount()
    {
        // On charge la première (et unique) ligne de la table structures
        // Si elle n'existe pas, on crée un nouvel objet vide.
        $structure = Structure::firstOrNew([]);

        $this->nom = $structure->nom;
        $this->email = $structure->email;
        $this->telephone1 = $structure->telephone1;
        $this->telephone2 = $structure->telephone2;
        $this->siteweb = $structure->siteweb;
        $this->adresse = $structure->adresse;
        $this->devise = $structure->devise;
        $this->logo = $structure->logo;
    }

    public function save(StructureService $structureService)
    {
        $request = new StoreStructureRequest();
        $validatedData = $this->validate($request->rules());

        // We also need to validate the image separately as it's not in the FormRequest
        $this->validate(['newLogo' => 'nullable|image|max:1024']);

        $structure = $structureService->saveStructure($validatedData, $this->newLogo);

        // On réinitialise le champ de fichier pour éviter les problèmes
        $this->newLogo = null;
        // On met à jour la propriété logo pour l'affichage
        $this->logo = $structure->logo;

        session()->flash('message', 'Informations enregistrées avec succès.');
    }

    public function render()
    {
        return view('livewire.settings.structure-form')
            ->layout('layouts.base', ['title' => 'Informations Structure']);
    }
}