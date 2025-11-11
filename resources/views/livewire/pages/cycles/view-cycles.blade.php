<div>
    @include('layouts.partials.contentHeader', ['title' => 'Gestion des Cycles'])
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-xs rounded-xl border-primary card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Liste des Cycles</h3>
                            <div class="card-tools">
                                @can('INSERT_CYCLES')
                                <a href="{{ route('cycles.create') }}" wire:navigate class="btn btn-primary btn-sm">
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
                                            <th class="text-center">Libellé</th>
                                            <th class="text-center">Date Début</th>
                                            <th class="text-center">Date Fin</th>
                                            <th class="text-center">Actif</th>
                                            <th class="text-center">Créé par</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($cycles as $cycle)
                                            <tr>
                                                <td>{{ $cycle->libelle }}</td>
                                                <td>{{ $cycle->date_debut->format('d/m/Y') }}</td>
                                                <td>{{ $cycle->date_fin->format('d/m/Y') }}</td>
                                                <td class="text-center">{{ $cycle->is_active ? 'Oui' : 'Non' }}</td>
                                                <td>{{ $cycle->user->username }}</td>
                                                                                                 <td class="text-center">
                                                                                                    @can('GENERATE_RECAP_CYCLE')
                                                                                                        <a href="{{ route('cycles.recap-pdf', $cycle->id) }}" target="_blank" class="btn btn-secondary btn-sm" title="Récapitulatif PDF">
                                                                                                            <i class="fas fa-file-pdf"></i>
                                                                                                        </a>
                                                                                                    @endcan
                                                                                                    @can('UPDATE_CYCLES')                                                    <a href="{{ route('cycles.edit', $cycle->id) }}" wire:navigate class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                                    @endcan
                                                    @can('DELETE_CYCLES')
                                                    <button wire:click="confirmDelete({{ $cycle->id }})" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">Aucun cycle trouvé.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @include('layouts.partials.confirmation-modal', [
                                'title' => 'Suppression d’un Cycle',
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
