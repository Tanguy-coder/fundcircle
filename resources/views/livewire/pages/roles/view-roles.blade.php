<div>
    @include('layouts.partials.contentHeader', ['title' => 'Liste des Roles'])
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card shadow-xs rounded-xl border-primary card-primary card-outline">
                <div class="card-header  text-white text-right">
                    @can('INSERT_ROLES')
                    <a href="{{ route('roles.create') }}" class="btn btn-primary" wire:navigate>
                        <i class="fas fa-plus-circle mr-1"></i>
                        Ajouter
                    </a>
                    @endcan
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped datatable">
                            <thead>
                            <tr>
                              <th class="text-center">Nom du Rôle</th>
                              <th class="text-center">description</th>
                              <th class="text-center">permissions</th>

                              <th class="text-center">Date de Création</th>
                              <th class="text-center">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($roles as $role)
                            <tr>
                              <td class="text-bold">{{ $role->nom }}</td>
                              <td class="fst-italic">{{ $role->description }}</td>
                              <td class="text-center"><span class="badge badge-primary">{{ $role->permissions->count() }}</span> </td>
                              <td class="text-center">{{ $role->created_at->format('d/m/Y H:i') }}</td>
                              <td class="text-center"> {{-- Centering the action column content as well --}}
                                  @can('UPDATE_ROLES')
                                  <a href="{{ route('roles.edit',$role->id) }}" wire:navigate class="btn btn-sm btn-secondary">
                                      <i class="fas fa-edit"></i> Modifier
                                  </a>
                                  @endcan
                                  @can('DELETE_ROLES')
                                  <button wire:click="confirmDelete({{ $role->id }})" class="btn btn-danger btn-sm">
                                      <i class="fas fa-trash"></i> Supprimer
                                  </button>
                                  @endcan
                              </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Aucun rôle trouvé.</td>
                            </tr>
                            @endforelse
                            </tbody>
                            {{-- Removed tfoot as it's not needed for dynamic data --}}
                          </table>
                    </div>
                    @include('layouts.partials.confirmation-modal', [
                        'title' => 'Suppression d’un Rôle',
                        'message' => $confirmMessage,
                        'confirmAction' => 'deleteConfirmed'
                    ])
                </div>
            </div>
        </div>
    </section>
    {{-- Do your work, then step back. --}}
</div>