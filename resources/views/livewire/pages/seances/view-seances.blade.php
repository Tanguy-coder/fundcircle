<div>
    @include('layouts.partials.contentHeader', ['title' => 'Liste des Séances'])

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-xs rounded-xl border-primary card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Toutes les séances</h3>
                            <div class="card-tools">
                                @can('INSERT_SEANCES')
                                    <a href="{{ route('seances.create') }}" class="btn btn-primary btn-sm" wire:navigate>
                                        <i class="fas fa-plus-circle mr-1"></i> Ajouter
                                    </a>
                                @endcan
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover table-sm datatable">
                                    <thead>
                                        <tr>
                                            <th>Cycle</th>
                                            <th class="text-center">Date</th>
                                            <th class="text-center">Statut</th>
                                            <th class="text-center">Montant Collecté</th>
                                            <th class="text-center">Créé par</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($seances as $seance)
                                            <tr>
                                                <td>{{ $seance->cycle->libelle }}</td>
                                                <td class="text-center">{{ \Carbon\Carbon::parse($seance->date)->format('d/m/Y') }}</td>
                                                <td class="text-center">
                                                    @if($seance->is_active)
                                                        <span class="badge badge-success">Actif</span>
                                                    @else
                                                        <span class="badge badge-danger">Inactif</span>
                                                    @endif
                                                </td>
                                                <td class="text-right font-weight-bold">{{ number_format($seance->collectes_sum_montant ?? 0, 0, ',', ' ') }} FCFA</td>
                                                <td>{{ $seance->user->username }} le {{ $seance->user->created_at->format('d/m/Y') }}</td>
                                                <td class="text-center">
                                                    @can('UPDATE_SEANCES')
                                                        <a href="{{ route('seances.edit', ['id' => $seance->id]) }}" class="btn btn-warning btn-sm" wire:navigate><i class="fas fa-edit"></i></a>
                                                    @endcan
                                                    @can('DELETE_SEANCES')
                                                        <button class="btn btn-danger btn-sm" wire:click="confirmDelete({{ $seance->id }})"><i class="fas fa-trash"></i></button>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">Aucune séance trouvée.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @include('layouts.partials.confirmation-modal', [
                                'title' => 'Suppression d’une Séance',
                                'message' => $confirmMessage,
                                'confirmAction' => 'deleteConfirmed'
                            ])
                        </div>
                    </div>
