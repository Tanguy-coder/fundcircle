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
                                        {{-- Le champ est désactivé et affiche le cycle actuel --}}
                                        <select class="form-control" disabled>
                                            <option value="{{ $restitution->adhesion->cycle->id }}" selected>{{ $restitution->adhesion->cycle->libelle }}</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Adhérent(e)</label>
                                         {{-- Le champ est désactivé et affiche l'adhérent actuel --}}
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
                                    <div class="form-group" wire:ignore>
                                        <label for="cycle_id">Cycle <span class="text-danger">*</span></label>
                                        <select class="form-control select2bs4 @error('cycle_id') is-invalid @enderror" id="cycle_id" wire:model.live="cycle_id">
                                            <option value="">Choisir un cycle</option>
                                            @foreach($cycles as $cycle)
                                                <option value="{{ $cycle->id }}">{{ $cycle->libelle }}</option>
                                            @endforeach
                                        </select>
                                        @error('cycle_id') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="form-group" wire:ignore>
                                        <label for="adhesion_id">Adhésion <span class="text-danger">*</span></label>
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
    function initializeSelect2() {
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
    }

    $(function () {
        // Initialisation au chargement de la page pour le mode Création initial
        initializeSelect2();
    });

    document.addEventListener('livewire:init', () => {
        Livewire.hook('morph.updated', ({ el, component }) => {
            // Ré-initialiser Select2 uniquement si nous sommes en mode Création
            // (car les champs en mode édition sont des <select> désactivés sans Select2)
            if (!component.serverMemo.data.isEditMode) {
                // Détruire les instances existantes avant de ré-initialiser
                $('#cycle_id').select2('destroy');
                $('#adhesion_id').select2('destroy');
                initializeSelect2();
            }
        });
    });
</script>
@endpush
