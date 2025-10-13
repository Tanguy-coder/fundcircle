<div>
    @include('layouts.partials.contentHeader', ['title' => $isEditMode ? 'Modifier l\'Adhésion' : 'Ajouter une Adhésion'])

    <div class="content">
        <div class="container-fluid row">
            <div class="card card-primary card-outline rounded-xl col-md-8 offset-2">
                <div class="card-header">
                    <h3 class="card-title">{{ $isEditMode ? 'Modifier l\'Adhésion' : 'Créer une nouvelle Adhésion' }}</h3>
                </div>
                @can($isEditMode ? 'UPDATE_ADHESIONS' : 'INSERT_ADHESIONS')
                <form wire:submit.prevent="store">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group" wire:ignore>
                                    <label for="membre_id">Membre <span class="text-danger">*</span></label>
                                    <select class="form-control select2bs4 @error('membre_id') is-invalid @enderror" id="membre_id">
                                        <option value="">Choisir un membre</option>
                                        @foreach($membres as $membre)
                                            <option value="{{ $membre->id }}" @if($membre->id == $membre_id) selected @endif data-type-id="{{ $membre->type->id }}">{{ $membre->nom }} {{ $membre->prenom }} ({{$membre->matricule}} | {{$membre->type->libelle}})</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('membre_id') <span class="text-danger">{{ $message }}</span> @enderror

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

                                <div class="form-group">
                                    <label for="date_adhesion">Date d'Adhésion <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date_adhesion') is-invalid @enderror" id="date_adhesion" wire:model.defer="date_adhesion">
                                    @error('date_adhesion') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="budjet">Budget</label>
                                    <input type="number" step="any" class="form-control @error('budjet') is-invalid @enderror" id="budjet" placeholder="Entrez le budget" wire:model.defer="budjet">
                                    @error('budjet') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="mise">Mise</label>
                                    <input type="number" step="any" class="form-control @error('mise') is-invalid @enderror" id="mise" placeholder="Entrez la mise" wire:model.defer="mise">
                                    @error('mise') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="objectif">Objectif</label>
                                    <input type="text" class="form-control @error('objectif') is-invalid @enderror" id="objectif" placeholder="Entrez l'objectif" wire:model.defer="objectif">
                                    @error('objectif') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="observaion">Observation</label>
                                    <textarea class="form-control @error('observaion') is-invalid @enderror" id="observaion" wire:model.defer="observaion"></textarea>
                                    @error('observaion') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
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
                        <a href="{{ route('adhesions') }}" wire:navigate class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary">{{ $isEditMode ? 'Modifier' : 'Créer' }}</button>
                    </div>
                </form>
                @else
                <div class="card-body">
                    <div class="alert alert-warning">
                        Vous n'avez pas la permission d\'accéder à ce formulaire.
                    </div>
                </div>
                @endcan
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
        $(function () {
            // Initialize Select2 Elements
            $('#membre_id').select2({
                theme: 'bootstrap4'
            }).on('change', function () {
                var selectedOption = $(this).find('option:selected');
                var typeId = selectedOption.data('type-id');
                @this.set('membre_id', $(this).val());
                @this.set('type_id', typeId);
            });

            $('#cycle_id').select2({
                theme: 'bootstrap4'
            }).on('change', function () {
                @this.set('cycle_id', $(this).val());
            });
        });
    </script>
    @endpush
</div>
