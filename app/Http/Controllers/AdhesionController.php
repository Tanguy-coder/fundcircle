<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdhesionRequest;
use App\Services\AdhesionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdhesionController extends BaseController
{
    protected AdhesionService $adhesionService;

    public function __construct(AdhesionService $adhesionService)
    {
        $this->adhesionService = $adhesionService;
    }

    public function index(): View
    {
        $adhesions = $this->adhesionService->getAllAdhesions();
        return view('adhesions.index', compact('adhesions'));
    }

    public function create(): View
    {
        // Je ne sais pas comment sera géré ici, Je verai avec le template
        return view('adhesions.create');
    }

    public function store(StoreAdhesionRequest $request): RedirectResponse
    {
        try {
            $this->adhesionService->create($request->validated());
            $this->flashSuccess('Adhésion créée avec succès.');
            return redirect()->route('adhesions.index');
        } catch (\Exception $e) {
            $this->flashError('Erreur lors de la création de l\'adhésion : ' . $e->getMessage());
            return back()->withInput();
        }
    }

    public function show(int $id): View
    {
        $adhesion = $this->adhesionService->show($id);
        return view('adhesions.show', compact('adhesion'));
    }

    public function edit(int $id): View
    {
        $adhesion = $this->adhesionService->show($id);
        // You might need to pass data for dropdowns (membres, types, cycles, users)
        return view('adhesions.edit', compact('adhesion'));
    }

    public function update(StoreAdhesionRequest $request, int $id): RedirectResponse
    {
        try {
            $this->adhesionService->update($id, $request->validated());
            $this->flashSuccess('Adhésion mise à jour avec succès.');
            return redirect()->route('adhesions.index');
        } catch (\Exception $e) {
            $this->flashError('Erreur lors de la mise à jour de l\'adhésion : ' . $e->getMessage());
            return back()->withInput();
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->adhesionService->delete($id);
            $this->flashSuccess('Adhésion supprimée avec succès.');
            return redirect()->route('adhesions.index');
        } catch (\Exception $e) {
            $this->flashError('Erreur lors de la suppression de l\'adhésion : ' . $e->getMessage());
            return back();
        }
    }
}
