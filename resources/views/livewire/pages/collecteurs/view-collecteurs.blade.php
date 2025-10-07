<div>
    @include('layouts.partials.contentHeader', ['title' => 'Gestion des Collecteurs'])
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-xs rounded-xl border-primary card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Liste des Collecteurs</h3>
                            <div class="card-tools">
                                @can('INSERT_COLLECTEURS')
                                <a href="{{ route('collecteurs.create') }}" class="btn btn-primary btn-sm" wire:navigate>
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
                                            <th class="text-center">Nom</th>
                                            <th class="text-center">Prénom</th>
                                            <th class="text-center">Email</th>
                                            <th class="text-center">Téléphone 1</th>
                                            <th class="text-center">Téléphone 2</th>
                                            <th class="text-center">Utilisateur</th>
                                            <th class="text-center">Statut</th>
                                            <th class="text-center">Date de Création</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($collecteurs as $collecteur)
                                        <tr>
                                            <td class="text-center">{{ $collecteur->id }}</td>
                                            <td class="text-bold">{{ $collecteur->nom }}</td>
                                            <td>{{ $collecteur->prenom }}</td>
                                            <td>{{ $collecteur->email }}</td>
                                            <td>{{ $collecteur->telephone1 }}</td>
                                            <td>{{ $collecteur->telephone2 }}</td>
                                            <td>{{ $collecteur->user->fullName() }}</td>
                                            <td class="text-center">
                                                @if($collecteur->is_active)
                                                    <span class="badge badge-success">Actif</span>
                                                @else
                                                    <span class="badge badge-danger">Inactif</span>
                                                @endif
                                            </td>
                                            <td class="text-center">{{ $collecteur->created_at->format('d/m/Y H:i') }}</td>
                                            <td class="text-center">
                                                @can('UPDATE_COLLECTEURS')
                                                <a wire:navigate href="{{ route('collecteurs.edit', $collecteur->id) }}"  class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @endcan
                                                @can('DELETE_COLLECTEURS')
                                                <button wire:click="deleteCollecteur({{ $collecteur->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer ce collecteur ?" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                @endcan
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="10" class="text-center">Aucun collecteur trouvé.</td>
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