<div>
    @include('layouts.partials.contentHeader', ['title' => $isEditMode ? 'Modifier la Restitution' : 'Ajouter une Restitution'])

    <div class="content">
        <div class="container-fluid row">
            <div class="card card-primary card-outline rounded-xl col-12">
                <div class="card-header">
                    <h3 class="card-title">{{ $isEditMode ? 'Modifier la Restitution' : 'Créer une nouvelle Restitution' }}</h3>
                </div>

                @can($isEditMode ? 'UPDATE_RESTITUTIONS' : 'INSERT_RESTITUTIONS')
                <form wire:submit.prevent="store">
                    <div class="card-body">
                        {{-- Utilisation d'une grille principale --}}
                        <div class="row">

                            {{-- COLONNE GAUCHE : Identification et Date --}}
                            <div class="col-md-6">

                                @if($isEditMode)
                                    {{-- Mode Édition : Affichage des champs désactivés (Cycle & Adhésion) --}}
                                    <div class="form-group">
                                        <label>Cycle</label>
                                        <select class="form-control" disabled>
                                            <option value="{{ $restitution->adhesion->cycle->id }}" selected>{{ $restitution->adhesion->cycle->libelle }}</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Adhérent(e)</label>
                                        <select class="form-control" disabled>
                                             <option value="{{ $restitution->adhesion->id }}" selected>{{ $membreInfo }}</option>
                                        </select>
                                    
                                    </div>
                                    <div class="form-group">
                                        <label for="date">Date de Restitution <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" wire:model.defer="date">
                                        @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                @else
                                    {{-- Mode Création : Champs sélectionnables (Cycle & Adhésion) --}}
                                    <div class="form-group">
                                        <label for="cycle_id">Cycle <span class="text-danger">*</span></label>
                                        <select class="form-control select2bs4 @error('cycle_id') is-invalid @enderror" id="cycle_id" wire:model.live="cycle_id">
                                            <option value="">Choisir un cycle</option>
                                            @foreach($cycles as $cycle)
                                                <option value="{{ $cycle->id }}">{{ $cycle->libelle }}</option>
                                            @endforeach
                                        </select>
                                        @error('cycle_id') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="adhesion_id">Adhérent(e) <span class="text-danger">*</span></label>
                                        <select class="form-control select2bs4 @error('adhesion_id') is-invalid @enderror" id="adhesion_id" wire:model.live="adhesion_id">
                                            <option value="">Choisir une adhésion</option>
                                            @foreach($adhesions as $adhesion)
                                                <option value="{{ $adhesion->id }}">{{ $adhesion->membre->nom }} {{ $adhesion->membre->prenom }} ({{$adhesion->membre->matricule}})</option>
                                            @endforeach
                                        </select>
                                        @error('adhesion_id') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>



                                    <div class="form-group">
                                        <label for="date">Date de Restitution <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" wire:model.defer="date">
                                        @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                @endif

                            </div>

                            {{-- COLONNE DROITE : Montant et Observations --}}
                            <div class="col-md-6">

                                <div class="form-group">
                                    <label for="montant">Montant <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control amount-input @error('montant') is-invalid @enderror" id="montant" placeholder="Entrez le montant" wire:model.defer="montant">
                                    @error('montant') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="details">Observation</label>
                                    <textarea class="form-control @error('details') is-invalid @enderror" id="details" rows="5" wire:model.defer="details" placeholder="Entrez les détails de la restitution..."></textarea>
                                    @error('details') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                        </div>

                        @if(!is_null($withdrawableAmount))
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="p-3 bg-light rounded border">
                                    <p class="mb-1"><strong>Total des cotisations :</strong> <strong class="float-right">{{ number_format($totalCotisations, 0, ',', ' ') }} F CFA</strong></p>

                                    @if($isEditMode)
                                        <p class="mb-1"><strong>Total des autres retraits :</strong> <strong class="float-right">{{ number_format($totalRestitutions, 0, ',', ' ') }} F CFA</strong></p>
                                    @else
                                        <p class="mb-1"><strong>Total des retraits :</strong> <strong class="float-right">{{ number_format($totalRestitutions, 0, ',', ' ') }} F CFA</strong></p>
                                    @endif

                                    <hr class="my-2">
                                    <div class="alert alert-success text-center py-2" role="alert">
                                        <h5 class="alert-heading mb-1 font-weight-bold">
                                            @if($isEditMode)
                                                Montant Disponible (avant cette restitution)
                                            @else
                                                Montant Disponible
                                            @endif
                                        </h5>
                                        <p class="mb-0" style="font-size: 2rem; font-weight: 700;">{{ number_format($withdrawableAmount, 0, ',', ' ') }} F CFA</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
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
    // This function initializes or re-initializes a select2 element
    // with a handler to communicate back to Livewire.
    function initSelect2(elementId, propertyName) {
        const element = $('#' + elementId);

        // Destroy any existing instance
        if (element.data('select2')) {
            element.select2('destroy');
        }

        element.select2({
            theme: 'bootstrap4'
        }).on('change', function() {
            // Manually update the Livewire property
            @this.set(propertyName, $(this).val());
        });
    }

    // Initialize on first page load
    $(function () {
        initSelect2('cycle_id', 'cycle_id');
        initSelect2('adhesion_id', 'adhesion_id');
    });

    // Re-initialize after Livewire updates the DOM
    document.addEventListener('livewire:init', () => {
        Livewire.hook('morph.updated', () => {
            // We only need to re-init adhesion_id if it was re-rendered.
            // But re-initializing both is safer and mirrors the 'collectes' pattern.
            initSelect2('cycle_id', 'cycle_id');
            initSelect2('adhesion_id', 'adhesion_id');
        });
    });
</script>
@endpush
