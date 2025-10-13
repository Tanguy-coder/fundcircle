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
                                <table id="example1" class="table table-bordered table-striped table-hover table-sm">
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
                                                    @can('UPDATE_CYCLES')
                                                    <a href="{{ route('cycles.edit', $cycle->id) }}" wire:navigate class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                                    @endcan
                                                    @can('DELETE_CYCLES')
                                                    <button wire:click="delete({{ $cycle->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer ce cycle ?" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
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
                        </div>
                        @push('scripts')
                        <script>
                            $(function () {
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
