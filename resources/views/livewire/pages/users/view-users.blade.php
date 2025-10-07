<div>
    @include('layouts.partials.contentHeader', ['title' => 'Gestion des Utilisateurs'])
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-xs rounded-xl border-primary card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Liste des Utilisateurs</h3>
                            <div class="card-tools">
                                @can('INSERT_USERS')
                                <a href="{{ route('users.create') }}" wire:navigate class="btn btn-primary btn-sm">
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
                                            <th class="text-center">Nom</th>
                                            <th class="text-center">Prénom</th>
                                            <th class="text-center">Email</th>
                                            <th class="text-center">Numéro du filleul</th>
                                            <th class="text-center">Rôles</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($users as $user)
                                            <tr>
                                                <td>{{ $user->nom }}</td>
                                                <td>{{ $user->prenom }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td class="text-center">{{ $user->membres_id ?? '-' }}</td>
                                                <td class="text-center">
                                                    @foreach($user->roles as $role)
                                                        <span class="badge badge-info">{{ $role->nom }}</span>
                                                    @endforeach
                                                </td>
                                                <td class="text-center">
                                                    @can('UPDATE_USERS')
                                                    <a href="{{ route('users.edit', $user->id) }}" wire:navigate class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                                    @endcan
                                                    @can('DELETE_USERS')
                                                    <button wire:click="deleteUser({{ $user->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer cet utilisateur ?" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">Aucun utilisateur trouvé.</td>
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
                        </script>                        @endpush
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>