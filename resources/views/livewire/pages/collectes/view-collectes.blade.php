<div>
    @include('layouts.partials.contentHeader', ['title' => 'Liste des Collectes'])

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-xs rounded-xl border-primary card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Toutes les collectes</h3>
                                                            <div class="card-tools">
                                                            @can('INSERT_COLLECTES')
                                                                <a href="{{ route('collectes.verify') }}" class="btn btn-success btn-sm" wire:navigate>
                                                                    <i class="fas fa-check-circle mr-1"></i> Verifier
                                                                </a>
                                                                <a href="{{ route('collectes.create') }}" class="btn btn-primary btn-sm" wire:navigate>
                                                                    <i class="fas fa-plus-circle mr-1"></i> Ajouter
                                                                </a>
                                                            @endcan
                                                        </div>                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover table-sm datatable">
                                    <thead>
                                        <tr>
                                            <th>Matricule</th>
                                            <th>Membre</th>
                                            <th>Ministère</th>
                                            <th>Collecteur</th>
                                            <th>Cycle</th>
                                            <th>Date Séance</th>
                                            <th class="text-center">Montant</th>
                                            <th class="text-center">Créé par</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($collectes as $collecte)
                                            <tr>
                                                <td>{{ $collecte->membre->matricule }}
                                                <td>{{ $collecte->membre->nom }} {{ $collecte->membre->prenom }}</td>
                                                <td>{{ $collecte->adhesion->type->libelle }}</td>
                                                <td>{{ $collecte->collecteur->nom }} {{ $collecte->collecteur->prenom }}</td>
                                                <td>{{ $collecte->seance->cycle->libelle}}</td>
                                                <td class="text-center">{{ date('d/m/Y', strtotime($collecte->seance->date))  }}</td>
                                                <td class="text-right">{{ number_format($collecte->montant, 0, ',', ' ') }}</td>
                                                <td class="text-center">{{ $collecte->user->username ?? 'N/A' }} le {{ date('d/m/Y à H:i', strtotime($collecte->created_at)) }}</td>
                                                <td class="text-center">
                                                    @can('UPDATE_COLLECTES')
                                                        <a href="{{ route('collectes.edit', ['id' => $collecte->id]) }}" class="btn btn-warning btn-sm" wire:navigate><i class="fas fa-edit"></i></a>
                                                    @endcan
                                                    @can('DELETE_COLLECTES')
                                                        <button class="btn btn-danger btn-sm" wire:click="confirmDelete({{ $collecte->id }})"><i class="fas fa-trash"></i></button>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center">Aucune collecte trouvée.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @include('layouts.partials.confirmation-modal', [
                                'title' => 'Suppression d’une Collecte',
                                'message' => $confirmMessage,
                                'confirmAction' => 'deleteConfirmed'
                            ])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
