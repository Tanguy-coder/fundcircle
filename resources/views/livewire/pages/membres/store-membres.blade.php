<div>
    @include('layouts.partials.contentHeader', ['title' => $isEditMode ? 'Modifier le Membre' : 'Ajouter un Membre'])

    <div class="content">
        <div class="container-fluid row">
            <div class="card card-primary card-outline rounded-xl col-md-8 offset-2">
                <div class="card-header">
                    <h3 class="card-title">{{ $isEditMode ? 'Modifier le Membre' : 'Créer un nouveau Membre' }}</h3>
                </div>
                @can($isEditMode ? 'UPDATE_MEMBRES' : 'INSERT_MEMBRES')
                <form wire:submit.prevent="store">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="matricule">Matricule <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('matricule') is-invalid @enderror" id="matricule" placeholder="Entrez le matricule" wire:model.defer="matricule" @if($isEditMode) readonly @endif>
                                    @error('matricule') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="nom">Nom <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" placeholder="Entrez le nom" wire:model.defer="nom">
                                    @error('nom') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="prenom">Prénom <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('prenom') is-invalid @enderror" id="prenom" placeholder="Entrez le prénom" wire:model.defer="prenom">
                                    @error('prenom') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="date_naissance">Date de Naissance <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date_naissance') is-invalid @enderror" id="date_naissance" wire:model.defer="date_naissance">
                                    @error('date_naissance') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group" wire:ignore>
                                    <label for="sexe">Sexe <span class="text-danger">*</span></label>
                                    <select class="form-control select2bs4 @error('sexe') is-invalid @enderror" id="sexe" wire:model.defer="sexe">
                                        <option value="">Choisir...</option>
                                        <option value="M">Masculin</option>
                                        <option value="F">Féminin</option>
                                    </select>
                                    @error('sexe') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="beneficiaire">Bénéficiaire <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('beneficiaire') is-invalid @enderror" id="beneficiaire" placeholder="Entrez le bénéficiaire" wire:model.defer="beneficiaire">
                                    @error('beneficiaire') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group" wire:ignore>
                                    <label for="tuteur">Tuteur</label>
                                    <select class="form-control select2bs4 @error('tuteur') is-invalid @enderror" id="tuteur" wire:model.defer="tuteur">
                                        <option value="">Choisir un tuteur</option>
                                        @foreach($membres as $membre)
                                            <option value="{{ $membre->matricule }}">{{ $membre->nom }} {{ $membre->prenom }}</option>
                                        @endforeach
                                    </select>
                                    @error('tuteur') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cni">CNI</label>
                                    <input type="text" class="form-control @error('cni') is-invalid @enderror" id="cni" placeholder="Entrez le CNI" wire:model.defer="cni">
                                    @error('cni') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="address">Adresse</label>
                                    <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" placeholder="Entrez l'adresse" wire:model.defer="address">
                                    @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="Entrez l'email" wire:model.defer="email">
                                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="telephone1">Téléphone 1 <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('telephone1') is-invalid @enderror" id="telephone1" placeholder="Entrez le téléphone principal" wire:model.defer="telephone1">
                                    @error('telephone1') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="telephone2">Téléphone 2 (Optionnel)</label>
                                    <input type="text" class="form-control @error('telephone2') is-invalid @enderror" id="telephone2" placeholder="Entrez le téléphone secondaire" wire:model.defer="telephone2">
                                    @error('telephone2') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="date_inscription">Date d'Inscription <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date_inscription') is-invalid @enderror" id="date_inscription" wire:model.defer="date_inscription">
                                    @error('date_inscription') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group" wire:ignore>
                                    <label for="type_id">Ministère <span class="text-danger">*</span></label>
                                    <select class="form-control select2bs4 @error('type_id') is-invalid @enderror" id="type_id" wire:model.defer="type_id">
                                        <option value="">Choisir...</option>
                                        @foreach($types as $type)
                                            <option value="{{ $type->id }}">{{ $type->libelle }}</option>
                                        @endforeach
                                    </select>
                                    @error('type_id') <span class="text-danger">{{ $message }}</span> @enderror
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
                        <a href="{{ route('membres') }}" wire:navigate class="btn btn-secondary">Annuler</a>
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
        $('.select2bs4').select2({
            theme: 'bootstrap4'
        });

        $('#sexe').on('change', function (e) {
            @this.set('sexe', $(this).val());
        });

        $('#tuteur').on('change', function (e) {
            @this.set('tuteur', $(this).val());
        });

        $('#type_id').on('change', function (e) {
            @this.set('type_id', $(this).val());
        });
    });
</script>
@endpush
