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
                                <table id="example1" class="table table-bordered table-striped table-hover table-sm">
                                    <thead>
                                        <tr>
                                            <th>Cycle</th>
                                            <th class="text-center">Date</th>
                                            <th class="text-center">Statut</th>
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
                                                <td>{{ $seance->user->username }} le {{ $seance->user->created_at->format('d/m/Y') }}</td>
                                                <td class="text-center">
                                                    @can('UPDATE_SEANCES')
                                                        <a href="{{ route('seances.edit', ['id' => $seance->id]) }}" class="btn btn-warning btn-sm" wire:navigate><i class="fas fa-edit"></i></a>
                                                    @endcan
                                                    @can('DELETE_SEANCES')
                                                        <button class="btn btn-danger btn-sm" wire:click="delete({{ $seance->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer cette séance?"><i class="fas fa-trash"></i></button>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Aucune séance trouvée.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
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
