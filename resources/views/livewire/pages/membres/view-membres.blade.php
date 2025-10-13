<div>
    @include('layouts.partials.contentHeader', ['title' => 'Gestion des Membres'])
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-xs rounded-xl border-primary card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Liste des Membres</h3>
                            <div class="card-tools">
                                @can('INSERT_MEMBRES')
                                <a href="{{ route('membres.create') }}" wire:navigate class="btn btn-primary btn-sm">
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
                                            <th class="text-center">Matricule</th>
                                            <th class="text-center">Nom</th>
                                            <th class="text-center">Prénom</th>
                                            <th class="text-center">Tuteur</th>
                                            <th class="text-center">Bénéficiaire</th>
                                            <th class="text-center">Email</th>
                                            <th class="text-center">Téléphone</th>
                                            <th class="text-center">Type</th>
                                            <th class="text-center">Actif</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($membres as $membre)
                                            <tr>
                                                <td>{{ $membre->matricule }}</td>
                                                <td>{{ $membre->nom }}</td>
                                                <td>{{ $membre->prenom }}</td>
                                                <td>{{ $membre->tuteur->nom ?? 'N/A' }}</td>
                                                <td>{{ $membre->beneficiaire }}</td>
                                                <td>{{ $membre->email }}</td>
                                                <td>{{ $membre->telephone1 }}</td>
                                                <td class="text-center">{{ $membre->type->libelle }}</td>
                                                <td class="text-center">{{ $membre->is_active ? 'Oui' : 'Non' }}</td>
                                                <td class="text-center">
                                                    @can('UPDATE_MEMBRES')
                                                    <a href="{{ route('membres.edit', $membre->id) }}" wire:navigate class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                                    @endcan
                                                    @can('DELETE_MEMBRES')
                                                    <button wire:click="delete({{ $membre->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer ce membre ?" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="10" class="text-center">Aucun membre trouvé.</td>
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
