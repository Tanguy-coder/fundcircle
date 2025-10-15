<div>
    @include('layouts.partials.contentHeader', ['title' => 'Liste des Restitutions'])

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-xs rounded-xl border-primary card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Toutes les restitutions</h3>
                            <div class="card-tools">
                                @can('INSERT_RESTITUTIONS')
                                    <a href="{{ route('restitutions.create') }}" class="btn btn-primary btn-sm" wire:navigate>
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
                                            <th>Adhésion</th>
                                            <th>Membre</th>
                                            <th class="text-center">Montant</th>
                                            <th class="text-center">Date Restitution</th>
                                            <th class="text-center">Créé par</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($restitutions as $restitution)
                                            <tr>
                                                <td>{{ $restitution->adhesion->membre->nom }} {{ $restitution->adhesion->membre->prenom }}</td>
                                                <td>{{ $restitution->adhesion->membre->nom }} {{ $restitution->adhesion->membre->prenom }}</td>
                                                <td class="text-right">{{ number_format($restitution->montant, 2, ',', ' ') }}</td>
                                                <td class="text-center">{{ \Carbon\Carbon::parse($restitution->date_restitution)->format('d/m/Y') }}</td>
                                                <td class="text-center">{{ $restitution->user->username ?? 'N/A' }}</td>
                                                <td class="text-center">
                                                    @can('UPDATE_RESTITUTIONS')
                                                        <a href="{{ route('restitutions.edit', ['id' => $restitution->id]) }}" class="btn btn-warning btn-sm" wire:navigate><i class="fas fa-edit"></i></a>
                                                    @endcan
                                                    @can('DELETE_RESTITUTIONS')
                                                        <button class="btn btn-danger btn-sm" wire:click="delete({{ $restitution->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer cette restitution?"><i class="fas fa-trash"></i></button>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">Aucune restitution trouvée.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>