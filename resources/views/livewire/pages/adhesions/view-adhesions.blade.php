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
                                <table id="example1" class="table table-bordered table-striped table-hover table-sm">
                                    <thead>
                                        <tr>
                                            <th>Membre</th>
                                            <th>Cycle</th>
                                            <th>Type</th>
                                            <th class="text-right">Montant Cotisé</th>
                                            <th class="text-center">Date Adhésion</th>
                                            <th class="text-center">Statut</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($adhesions as $adhesion)
                                            <tr>
                                                <td>{{ $adhesion->membre->nom }} {{ $adhesion->membre->prenom }}</td>
                                                <td>{{ $adhesion->cycle->libelle }}</td>
                                                <td>{{ $adhesion->type->libelle }}</td>
                                                <td class="text-right">{{ number_format($adhesion->collectes_sum_montant ?? 0, 0, ',', ' ') }}</td>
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
                                                        <button class="btn btn-danger btn-sm" wire:click="delete({{ $adhesion->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer cette adhésion?"><i class="fas fa-trash"></i></button>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">Aucune adhésion trouvée.</td>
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
