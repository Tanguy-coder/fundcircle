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

                                @if($isEditMode)
                                    <div class="form-group">
                                        <label>Cycle</label>
                                        <p class="form-control-static">{{ $restitution->adhesion->cycle->libelle }}</p>
                                    </div>
                                    <div class="form-group">
                                        <label>Adhérent(e)</label>
                                        <p class="form-control-static">{{ $membreInfo }}</p>
                                    </div>
                                @else
                                    <div class="form-group" wire:ignore>
                                        <label for="cycle_id">Cycle <span class="text-danger">*</span></label>
                                        <select class="form-control @error('cycle_id') is-invalid @enderror" id="cycle_id" wire:model.live="cycle_id">
                                            <option value="">Choisir un cycle</option>
                                            @foreach($cycles as $cycle)
                                                <option value="{{ $cycle->id }}">{{ $cycle->libelle }}</option>
                                            @endforeach
                                        </select>
                                        @error('cycle_id') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="form-group" wire:ignore>
                                        <select class="form-control" id="adhesion_id" wire:model="adhesion_id">
                                            <option value="">Choisir une adhésion</option>
                                            @foreach($adhesions as $adhesion)
                                                <option value="{{ $adhesion->id }}">{{ $adhesion->membre->matricule }} | {{ $adhesion->membre->nom }} {{ $adhesion->membre->prenom }} | {{ $adhesion->cycle->libelle }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('adhesion_id') <span class="text-danger">{{ $message }}</span> @enderror
                                @endif

                                <div class="form-group">
                                    <label for="montant">Montant <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control amount-input @error('montant') is-invalid @enderror" id="montant" placeholder="Entrez le montant" wire:model.defer="montant">
                                    @error('montant') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date">Date de Restitution <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" wire:model.defer="date">
                                    @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="details">Observation</label>
                                    <textarea class="form-control @error('details') is-invalid @enderror" id="details" wire:model.defer="details"></textarea>
                                    @error('details') <span class="text-danger">{{ $message }}</span> @enderror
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
</div>
@push('scripts')
<script>
    $(function () {
        // Initialize Select2 Elements
        $('#cycle_id').select2({
            theme: 'bootstrap4'
        }).on('change', function () {
            @this.set('cycle_id', $(this).val());
        });

        $('#adhesion_id').select2({
            theme: 'bootstrap4'
        }).on('change', function () {
            @this.set('adhesion_id', $(this).val());
        });
    });

    document.addEventListener('livewire:init', () => {
        Livewire.hook('morph.updated', ({ el, component }) => {
            // Re-initialize Select2 after Livewire updates the DOM
            $('#cycle_id').select2({ theme: 'bootstrap4' });
            $('#adhesion_id').select2({ theme: 'bootstrap4' });
        });
    });
</script>
@endpush
