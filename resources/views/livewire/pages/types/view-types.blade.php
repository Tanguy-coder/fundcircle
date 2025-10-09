<div>
    @include('layouts.partials.contentHeader', ['title' => 'Gestion des Types'])
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-xs rounded-xl border-primary card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Liste des Types</h3>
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
                                <table id="example1" class="table table-bordered table-striped table-hover table-sm">
                                    <thead>
                                        <tr>
                                            <th class="text-center">ID</th>
                                            <th class="text-center">Libellé</th>
                                            <th class="text-center">Statut</th>
                                            <th class="text-center">Date de Création</th>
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
                                            <td class="text-center">{{ $type->created_at->format('d/m/Y H:i') }}</td>
                                            <td class="text-center">
                                                @can('UPDATE_TYPES')
                                                <a wire:navigate href="{{ route('types.edit', $type->id) }}"  class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @endcan
                                                @can('DELETE_TYPES')
                                                <button wire:click="deleteType({{ $type->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer ce type ?" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                @endcan
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Aucun type trouvé.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @push('scripts')
                        <script>
                            $(function () {
                                // Check if DataTable is already initialized
                                if ($.fn.DataTable.isDataTable('#example1')) {
                                    $('#example1').DataTable().destroy();
                                }

                                $("#example1").DataTable({
                                    "responsive": true, "lengthChange": false, "autoWidth": false,
                                    "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
                                }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
                            });
                        </script>
                        @endpush
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
