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
                                    <a href="{{ route('collectes.create') }}" class="btn btn-primary btn-sm" wire:navigate>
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
                                            <th>Membre</th>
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
                                                <td>{{ $collecte->membre->nom }} {{ $collecte->membre->prenom }}</td>
                                                <td>{{ $collecte->collecteur->nom }} {{ $collecte->collecteur->prenom }}</td>
                                                <td>{{ $collecte->seance->cycle->libelle}}</td>
                                                <td class="text-center">{{ date('d/m/Y', strtotime($collecte->seance->date))  }}</td>
                                                <td class="text-right">{{ number_format($collecte->montant, 2, ',', ' ') }}</td>
                                                <td class="text-center">{{ $collecte->user->username ?? 'N/A' }} le {{ date('d/m/Y à H:i', strtotime($collecte->created_at)) }}</td>
                                                <td class="text-center">
                                                    @can('UPDATE_COLLECTES')
                                                        <a href="{{ route('collectes.edit', ['id' => $collecte->id]) }}" class="btn btn-warning btn-sm" wire:navigate><i class="fas fa-edit"></i></a>
                                                    @endcan
                                                    @can('DELETE_COLLECTES')
                                                        <button class="btn btn-danger btn-sm" wire:click="delete({{ $collecte->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer cette collecte?"><i class="fas fa-trash"></i></button>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">Aucune collecte trouvée.</td>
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
