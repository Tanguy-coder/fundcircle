<div>
    @include('layouts.partials.contentHeader', ['title' => 'Gestion des Ministères'])
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-xs rounded-xl border-primary card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Liste des Ministères</h3>
                            <div class="card-tools">
                                @can('INSERT_TYPES')
                                <a href="{{ route('types.create') }}" class="btn btn-primary btn-sm" wire:navigate>
                                    <i class="fas fa-plus-circle mr-1"></i>
                                    Ajouter
                                </a>
                                @endcan
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover table-sm datatable">
                                    <thead>
                                        <tr>
                                            <th class="text-center">ID</th>
                                            <th class="text-center">Libellé</th>
                                            <th class="text-center">Statut</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($types as $type)
                                        <tr>
                                            <td class="text-center">{{ $type->id }}</td>
                                            <td class="text-bold">{{ $type->libelle }}</td>
                                            <td class="text-center">
                                                @if($type->is_active)
                                                    <span class="badge badge-success">Actif</span>
                                                @else
                                                    <span class="badge badge-danger">Inactif</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @can('UPDATE_TYPES')
                                                <a wire:navigate href="{{ route('types.edit', $type->id) }}"  class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @endcan
                                                @can('DELETE_TYPES')
                                                <button wire:click="confirmDelete({{ $type->id }})" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                @endcan
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Aucun ministère trouvé.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @include('layouts.partials.confirmation-modal', [
                                'title' => 'Suppression d’un Ministère',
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
