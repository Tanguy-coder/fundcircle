<div>
    @include('layouts.partials.contentHeader', ['title' => $isEditMode ? 'Modifier le rôle' : 'Créer un nouveau rôle'])
    <section class="content">
        <div class="container-fluid row">
            <div class="col-md-10 offset-1">
                <div class="card card-outline card-primary shadow-xs rounded-xl">

                    <div class="card-body">
                        <form wire:submit.prevent="saveRole">
                            <div class="modal-header">
                                <h5 class="modal-title" id="roleModalLabel">
                                    <i class="fas {{ $isEditMode ? 'fa-edit' : 'fa-plus-circle' }} mr-2"></i>
                                    <span>{{ $isEditMode ? 'Modifier le rôle' : 'Créer un nouveau rôle' }}</span>
                                </h5>

                            </div>

                            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                                <p class="text-muted mb-3">
                                    {{ $isEditMode ? 'Modifiez les détails de ce rôle ci-dessous' : 'Remplissez les détails pour créer un nouveau rôle' }}
                                </p>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nom">Nom du rôle <span class="text-danger">*</span></label>
                                            <input
                                                type="text"
                                                class="form-control @error('nom') is-invalid @enderror"
                                                id="nom"
                                                wire:model.defer="nom"
                                                required
                                            >
                                            @error('nom')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="description">Description</label>
                                            <input
                                                type="text"
                                                class="form-control @error('description') is-invalid @enderror"
                                                id="description"
                                                wire:model.defer="description"
                                            >
                                            @error('description')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="mb-0 font-weight-bold">Permissions</h6>
                                        <div class="d-flex align-items-center">
                                            <div class="custom-control custom-checkbox mr-3">
                                                <input type="checkbox" class="custom-control-input" id="selectAllPermissions" wire:model.live="selectAll">
                                                <label class="custom-control-label" for="selectAllPermissions">Tout cocher</label>
                                            </div>
                                            <div class="form-group mb-0" style="width: 300px;">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                                                    </div>
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        wire:model.live.debounce.300ms="searchTerm"
                                                        placeholder="Rechercher une permission..."
                                                    >
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="permissionsContainer" style="max-height: 400px; overflow-y: auto; padding-right: 10px;">
                                        @if($this->filteredPermissions->count() > 0)
                                            <div class="row">
                                                @foreach($this->filteredPermissions as $permission)
                                                    <div class="col-md-4">
                                                        <div class="card card-outline card-primary mb-3 permission-card" wire:key="permission-{{ $permission->id }}">
                                                            <div class="card-body p-3">
                                                                <div class="custom-control custom-checkbox">
                                                                    <input
                                                                        type="checkbox"
                                                                        class="custom-control-input"
                                                                        id="permission_{{ $permission->id }}"
                                                                        wire:model="selectedPermissions"
                                                                        value="{{ $permission->id }}"
                                                                    >
                                                                    <label class="custom-control-label font-weight-normal" for="permission_{{ $permission->id }}">
                                                                        {{ $permission->nom }}
                                                                    </label>
                                                                </div>
                                                                @if($permission->description)
                                                                <p class="text-muted small mb-0 ml-4 mt-1">
                                                                    {{ $permission->description }}
                                                                </p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-center py-5 text-muted">
                                                @if(empty($searchTerm))
                                                    <i class="fas fa-info-circle fa-3x mb-3"></i>
                                                    <p>Aucune permission disponible</p>
                                                @else
                                                    <i class="fas fa-search fa-3x mb-3"></i>
                                                    <p>Aucune permission trouvée pour "<strong>{{ $searchTerm }}</strong>"</p>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal" wire:click="backtoList">
                                    <i class="fas fa-times mr-1"></i> Annuler
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas {{ $isEditMode ? 'fa-save' : 'fa-plus' }} mr-1"></i>
                                    {{ $isEditMode ? 'Mettre à jour' : 'Créer' }} le rôle
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
