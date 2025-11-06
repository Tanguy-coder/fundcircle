<div>
    @include('layouts.partials.contentHeader', ['title' => 'Liste des Adhésions'])

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-xs rounded-xl border-primary card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Toutes les adhésions</h3>
                            <div class="card-tools">
                                @can('INSERT_ADHESIONS')
                                    <a href="{{ route('adhesions.create') }}" class="btn btn-primary btn-sm" wire:navigate>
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
                                            <th>Mle</th>
                                            <th>Membre</th>
                                            <th>Ministère</th>
                                            <th>Cycle</th>
                                            <th>Ministère</th>
                                            <th>Budget</th>
                                            <th>Mise</th>
                                            <th>Objectif</th>
                                            <th class="text-right">Montant Cotisé</th>
                                            <th class="text-right">Cumul Retraits</th>
                                            <th class="text-right">Reste</th>
                                            <th class="text-center">Date Adhésion</th>
                                            <th class="text-center">Statut</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($adhesions as $adhesion)
                                            <tr>
                                                <td>{{ $adhesion->membre->matricule }}</td>
                                                <td>{{ $adhesion->membre->nom }} {{ $adhesion->membre->prenom }}</td>
                                                <td>{{ $adhesion->type->libelle }}
                                                <td>{{ $adhesion->cycle->libelle }}</td>
                                                <td>{{ $adhesion->type->libelle }}</td>
                                                <td>{{ number_format($adhesion->budjet ?? 0, 0, ',', ' ') }}</td>
                                                <td>{{ number_format($adhesion->mise ?? 0, 0, ',', ' ') }}</td>
                                                <td>{{ $adhesion->objectif }}</td>
                                                <td class="text-right">{{ number_format($adhesion->collectes_sum_montant ?? 0, 0, ',', ' ') }}</td>
                                                <td class="text-right">{{ number_format($adhesion->restitutions_sum_montant ?? 0, 0, ',', ' ') }}</td>
                                                <td class="text-right">{{ number_format(($adhesion->collectes_sum_montant ?? 0) - ($adhesion->restitutions_sum_montant ?? 0), 0, ',', ' ') }}</td>
                                                <td class="text-center">{{ \Carbon\Carbon::parse($adhesion->date_adhesion)->format('d/m/Y') }}</td>
                                                <td class="text-center">
                                                    @if($adhesion->is_active)
                                                        <span class="badge badge-success">Actif</span>
                                                    @else
                                                        <span class="badge badge-danger">Inactif</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @can('UPDATE_ADHESIONS')
                                                        <a href="{{ route('adhesions.edit', ['id' => $adhesion->id]) }}" class="btn btn-warning btn-sm" wire:navigate><i class="fas fa-edit"></i></a>
                                                    @endcan
                                                    @can('DELETE_ADHESIONS')
                                                        <button class="btn btn-danger btn-sm" wire:click="confirmDelete({{ $adhesion->id }})"><i class="fas fa-trash"></i></button>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="14" class="text-center">Aucune adhésion trouvée.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @include('layouts.partials.confirmation-modal', [
                                'title' => 'Suppression d’une Adhésion',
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
