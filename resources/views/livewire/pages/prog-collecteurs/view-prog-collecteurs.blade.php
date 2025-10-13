<div>
    @include('layouts.partials.contentHeader', ['title' => 'Programmation des Collecteurs'])

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-xs rounded-xl border-primary card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Toutes les programmations</h3>
                            <div class="card-tools">
                                @can('INSERT_COLLECTEUR_PROGS')
                                    <a href="{{ route('prog-collecteurs.create') }}" class="btn btn-primary btn-sm" wire:navigate>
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
                                            <th>Collecteur</th>
                                            <th>Type</th>
                                            <th>Cycle</th>
                                            <th class="text-center">Créé par</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($progs as $prog)
                                            <tr>
                                                <td>{{ $prog->collecteur->nom }} {{ $prog->collecteur->prenom }}</td>
                                                <td>{{ $prog->type->libelle }}</td>
                                                <td>{{ $prog->cycle->libelle }}</td>
                                                <td class="text-center">{{ $prog->user->username ?? 'N/A' }} le {{ $prog->user->created_at->format('d/m/Y à H:i') }}</td>
                                                <td class="text-center">
                                                    @can('UPDATE_COLLECTEUR_PROGS')
                                                        <a href="{{ route('prog-collecteurs.edit', ['id' => $prog->id]) }}" class="btn btn-warning btn-sm" wire:navigate><i class="fas fa-edit"></i></a>
                                                    @endcan
                                                    @can('DELETE_COLLECTEUR_PROGS')
                                                        <button class="btn btn-danger btn-sm" wire:click="delete({{ $prog->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer cette programmation?"><i class="fas fa-trash"></i></button>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Aucune programmation trouvée.</td>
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
