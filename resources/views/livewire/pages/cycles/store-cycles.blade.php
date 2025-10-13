<div>
    @include('layouts.partials.contentHeader', ['title' => $isEditMode ? 'Modifier le Cycle' : 'Ajouter un Cycle'])

    <div class="content">
        <div class="container-fluid row">
            @if (session()->has('alert-success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('alert-success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @if (session()->has('alert-error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('alert-error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            <div class="card card-primary card-outline rounded-xl col-md-8 offset-2">
                <div class="card-header">
                    <h3 class="card-title">{{ $isEditMode ? 'Modifier le Cycle' : 'Créer un nouveau Cycle' }}</h3>
                </div>
                @can($isEditMode ? 'UPDATE_CYCLES' : 'INSERT_CYCLES')
                <form wire:submit.prevent="store">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="libelle">Libellé <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('libelle') is-invalid @enderror" id="libelle" placeholder="Entrez le libellé du cycle" wire:model.defer="libelle">
                                    @error('libelle') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="date_debut">Date de Début <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date_debut') is-invalid @enderror" id="date_debut" wire:model.defer="date_debut">
                                    @error('date_debut') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="date_fin">Date de Fin <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date_fin') is-invalid @enderror" id="date_fin" wire:model.defer="date_fin">
                                    @error('date_fin') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="is_active" wire:model.defer="is_active">
                                        <label class="custom-control-label" for="is_active">Actif</label>
                                    </div>
                                    @error('is_active') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <a href="{{ route('cycles') }}" wire:navigate class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary">{{ $isEditMode ? 'Modifier' : 'Créer' }}</button>
                    </div>
                </form>
                @else
                <div class="card-body">
                    <div class="alert alert-warning">
                        Vous n'avez pas la permission d'accéder à ce formulaire.
                    </div>
                </div>
                @endcan
            </div>
        </div>
    </div>
</div>
