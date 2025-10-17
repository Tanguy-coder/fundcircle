<div>
    @include('layouts.partials.contentHeader', ['title' => $isEditMode ? 'Modifier la Programmation' : 'Ajouter une Programmation'])

    <div class="content">
        <div class="container-fluid row">
            <div class="card card-primary card-outline rounded-xl col-md-8 offset-2">
                <div class="card-header">
                    <h3 class="card-title">{{ $isEditMode ? 'Modifier la Programmation' : 'Créer une nouvelle Programmation' }}</h3>
                </div>
                @can($isEditMode ? 'UPDATE_COLLECTEUR_PROGS' : 'INSERT_COLLECTEUR_PROGS')
                <form wire:submit.prevent="store">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group" wire:ignore>
                                    <label for="collecteur_id">Collecteur <span class="text-danger">*</span></label>
                                    <select class="form-control select2bs4 @error('collecteur_id') is-invalid @enderror" id="collecteur_id">
                                        <option value="">Choisir un collecteur</option>
                                        @foreach($collecteurs as $collecteur)
                                            <option value="{{ $collecteur->id }}" @if($collecteur->id == $collecteur_id) selected @endif>{{ $collecteur->nom }} {{ $collecteur->prenom }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('collecteur_id') <span class="text-danger">{{ $message }}</span> @enderror

                                <div class="form-group" wire:ignore>
                                    <label for="type_id">Ministère <span class="text-danger">*</span></label>
                                    <select class="form-control select2bs4 @error('type_id') is-invalid @enderror" id="type_id">
                                        <option value="">Choisir un ministère</option>
                                        @foreach($types as $type)
                                            <option value="{{ $type->id }}" @if($type->id == $type_id) selected @endif>{{ $type->libelle }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('type_id') <span class="text-danger">{{ $message }}</span> @enderror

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
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <a href="{{ route('prog-collecteurs') }}" wire:navigate class="btn btn-secondary">Annuler</a>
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
            $('#collecteur_id, #type_id, #cycle_id').select2({ theme: 'bootstrap4' });

            $('#collecteur_id').on('change', function() {
                @this.set('collecteur_id', $(this).val());
            });
            $('#type_id').on('change', function() {
                @this.set('type_id', $(this).val());
            });
            $('#cycle_id').on('change', function() {
                @this.set('cycle_id', $(this).val());
            });
        });
    </script>
    @endpush
</div>
