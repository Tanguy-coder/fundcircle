<div>
    @include('layouts.partials.contentHeader', ['title' => $isEditMode ? 'Modifier le Ministère' : 'Ajouter un Ministère'])

    <div class="content">
        <div class="container-fluid row">
            <div class="card card-primary card-outline col-md-6 offset-3">
                <div class="card-header">
                    <h3 class="card-title">{{ $isEditMode ? 'Modifier le Ministère' : 'Créer un nouveau Ministère' }}</h3>
                </div>
                <form wire:submit.prevent="store">
                    <div class="card-body">
                        <div class="form-group">
                            <label for="libelle">Libellé <span class="text-danger">*</span></label>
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
                    <div class="card-footer text-right">
                        <a href="{{ route('types') }}" wire:navigate class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary">{{ $isEditMode ? 'Modifier' : 'Créer' }}</button>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
