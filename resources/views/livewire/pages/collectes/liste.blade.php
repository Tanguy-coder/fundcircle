   {{-- Etape 2: Saisie des montants --}}
   <div class="row mb-3">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="text-primary"><strong>Collecteur:</strong> {{ $validatedCollecteurProg->collecteur->nom }} {{ $validatedCollecteurProg->collecteur->prenom }}</h4>
            <h5><strong>Séance:</strong> {{ $validatedCollecteurProg->cycle->libelle }} - {{ date('d/m/Y', strtotime($seances->find($selectedSeance)->date)) }}</h5>
            <h6><strong>Type:</strong> {{ $types->find($selectedType)->libelle }}</h6>
        </div>
        <button class="btn btn-warning btn-sm" wire:click="cancelSelection">Modifier la sélection</button>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="form-group">
            <input type="text" class="form-control" wire:model.live.debounce.300ms="searchQuery" placeholder="Rechercher un adhérent (matricule, nom, prénom)">
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Mise</th>
                        <th>Montant Collecté</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($adherents as $adhesion)
                    <tr>
                        <td>{{ $adhesion->membre->matricule }}</td>
                        <td>{{ $adhesion->membre->nom }}</td>
                        <td>{{ $adhesion->membre->prenom }}</td>
                        <td>{{ number_format($adhesion->montant_adhesion, 0, '', ' ') }}</td>
                        <td>
                            <input type="text" class="form-control" wire:model.live="amounts.{{ $adhesion->id }}" placeholder="0">
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Aucun adhérent trouvé pour cette sélection.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card-footer text-right">
    <button type="button" class="btn btn-primary" wire:click="saveCollectes">Enregistrer les Collectes</button>
</div>
