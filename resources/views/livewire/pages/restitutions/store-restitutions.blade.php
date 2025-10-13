<div>
    @include('layouts.partials.contentHeader', ['title' => $isEditMode ? 'Modifier la Restitution' : 'Ajouter une Restitution'])

    <div class="content">
        <div class="container-fluid row">
            <div class="card card-primary card-outline rounded-xl col-md-8 offset-2">
                <div class="card-header">
                    <h3 class="card-title">{{ $isEditMode ? 'Modifier la Restitution' : 'Créer une nouvelle Restitution' }}</h3>
                </div>
                @can($isEditMode ? 'UPDATE_RESTITUTIONS' : 'INSERT_RESTITUTIONS')
                <form wire:submit.prevent="store">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group" >
                                    <label for="cycle_id">Cycle <span class="text-danger">*</span></label>
                                    <select class="form-control @error('cycle_id') is-invalid @enderror" id="cycle_id" wire:change="getAdhesions" wire:model.live="cycle_id">
                                        <option value="">Choisir un cycle</option>
                                        @foreach($cycles as $cycle)
                                            <option value="{{ $cycle->id }}" @if($cycle->id == $cycle_id) selected @endif>{{ $cycle->libelle }}</option>
                                        @endforeach
                                    </select>
                                    @error('cycle_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="adhesion_id">Adhésion <span class="text-danger">*</span></label>
                                    <select class="form-control select2bs4 @error('adhesion_id') is-invalid @enderror" id="adhesion_id">
                                        <option value="">Choisir une adhésion</option>
                                        @foreach($this->adhesions as $adhesion)
                                            <option value="{{ $adhesion->id }}" @if($adhesion->id == $adhesion_id) selected @endif>{{ $adhesion->membre->nom }} {{ $adhesion->membre->prenom }} ({{ $adhesion->cycle->libelle }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('adhesion_id') <span class="text-danger">{{ $message }}</span> @enderror

                                <div class="form-group">
                                    <label for="montant">Montant <span class="text-danger">*</span></label>
                                    <input type="number" step="any" class="form-control @error('montant') is-invalid @enderror" id="montant" placeholder="Entrez le montant" wire:model.defer="montant">
                                    @error('montant') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date_restitution">Date de Restitution <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date_restitution') is-invalid @enderror" id="date_restitution" wire:model.defer="date_restitution">
                                    @error('date_restitution') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="observation">Observation</label>
                                    <textarea class="form-control @error('observation') is-invalid @enderror" id="observation" wire:model.defer="observation"></textarea>
                                    @error('observation') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <a href="{{ route('restitutions') }}" wire:navigate class="btn btn-secondary">Annuler</a>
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
            // Initialize Select2 for adhesion
            $('#adhesion_id').select2({ theme: 'bootstrap4' });

            // Event handler for adhesion selection
            $('#adhesion_id').on('select2:select', function(e) {
                @this.set('adhesion_id', e.params.data.id);
            });

            // Livewire event listener to re-initialize select2 after cycle filter
            Livewire.on('adhesionsUpdated', function() {
                $('#adhesion_id').select2({ theme: 'bootstrap4' });
            });

            // Ensure initial values are set in edit mode
            if (@this.isEditMode) {
                // Set initial cycle
                $('#cycle_id').val(@this.cycle_id).trigger('change');

                // Set initial adhesion
                $('#adhesion_id').val(@this.adhesion_id);
                $('#adhesion_id').trigger('change');
            }
        });

        document.addEventListener('livewire:init', () => {
            Livewire.hook('morph.updated', ({ el, component }) => {
                if (el.id === 'adhesion_id') {
                    $('#adhesion_id').select2({ theme: 'bootstrap4' });
                }
            });
        });
    </script>
    @endpush
</div>
