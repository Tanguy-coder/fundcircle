<div>
    @include('layouts.partials.contentHeader', ['title' => $isEditMode ? 'Modifier la Séance' : 'Ajouter une Séance'])

    <div class="content">
        <div class="container-fluid row">
            <div class="card card-primary card-outline rounded-xl col-md-8 offset-2">
                <div class="card-header">
                    <h3 class="card-title">{{ $isEditMode ? 'Modifier la Séance' : 'Créer une nouvelle Séance' }}</h3>
                </div>
                @can($isEditMode ? 'UPDATE_SEANCES' : 'INSERT_SEANCES')
                <form wire:submit.prevent="store">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group" wire:ignore>
                                    <label for="cycle_id">Cycle <span class="text-danger">*</span></label>
                                    <select class="form-control select2bs4 @error('cycle_id') is-invalid @enderror" id="cycle_id">
                                        <option value="">Choisir un cycle</option>
                                        @foreach($cycles as $cycle)
                                            <option value="{{ $cycle->id }}" @if($cycle->id == $cycle_id) selected @endif>{{ $cycle->libelle }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('cycle_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date">Date de la Séance <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" wire:model.defer="date">
                                    @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="is_active" wire:model.defer="is_active" checked>
                                        <label class="custom-control-label" for="is_active">Actif</label>
                                    </div>
                                    @error('is_active') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <a href="{{ route('seances') }}" wire:navigate class="btn btn-secondary">Annuler</a>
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
    @push('scripts')
    <script>
        $(function() {
            var cycleSelect = $('#cycle_id');
            cycleSelect.select2({ theme: 'bootstrap4' });
            cycleSelect.on('change', function() {
                @this.set('cycle_id', $(this).val());
            });
        });
    </script>
    @endpush
</div>
