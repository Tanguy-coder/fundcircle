<div>
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">{{ $isEditMode ? 'Modifier le Type' : 'Créer un Type' }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('types') }}">Types</a></li>
                        <li class="breadcrumb-item active">{{ $isEditMode ? 'Modification' : 'Création' }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{ $isEditMode ? 'Modifier le Type' : 'Créer un nouveau Type' }}</h3>
                </div>
                <form wire:submit.prevent="store">
                    <div class="card-body">
                        <div class="form-group">
                            <label for="libelle">Libellé</label>
                            <input type="text" class="form-control @error('libelle') is-invalid @enderror" id="libelle" placeholder="Entrez le libellé" wire:model.defer="libelle">
                            @error('libelle') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="is_active" wire:model.defer="is_active">
                                <label class="custom-control-label" for="is_active">Actif</label>
                            </div>
                            @error('is_active') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">{{ $isEditMode ? 'Modifier' : 'Créer' }}</button>
                        <a href="{{ route('types') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>