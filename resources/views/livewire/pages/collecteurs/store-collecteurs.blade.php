<div>

    @include('layouts.partials.contentHeader', ['title' => $isEditMode ? 'Modifier le Collecteur' : 'Ajouter un Collecteur'])

    <div class="content">
        <div class="container-fluid row">
            @if (session()->has('alert-success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('alert-success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @if (session()->has('alert-error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('alert-error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            <div class="card card-primary card-outline rounded-xl col-md-6 offset-3">
                <div class="card-header">
                    <h3 class="card-title">{{ $isEditMode ? 'Modifier le Collecteur' : 'Créer un nouveau Collecteur' }}</h3>
                </div>
                @can($isEditMode ? 'UPDATE_COLLECTEURS' : 'INSERT_COLLECTEURS')
                <form wire:submit.prevent="store">
                    <div class="card-body">
                        <div class="form-group">
                            <label for="nom">Nom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" placeholder="Entrez le nom" wire:model="nom">
                            @error('nom') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="prenom">Prénom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('prenom') is-invalid @enderror" id="prenom" placeholder="Entrez le prénom" wire:model="prenom">
                            @error('prenom') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="Entrez l'email" wire:model="email">
                            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="telephone1">Téléphone 1 <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('telephone1') is-invalid @enderror" id="telephone1" placeholder="Entrez le téléphone principal" wire:model="telephone1">
                            @error('telephone1') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="telephone2">Téléphone 2 (Optionnel)</label>
                            <input type="text" class="form-control @error('telephone2') is-invalid @enderror" id="telephone2" placeholder="Entrez le téléphone secondaire" wire:model="telephone2">
                            @error('telephone2') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="is_active" wire:model="is_active">
                                <label class="custom-control-label" for="is_active">Actif</label>
                            </div>
                            @error('is_active') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group" wire:ignore>
                            <label for="user_id">Utilisateur <span class="text-danger">*</span></label>
                            <select class="form-control select2bs4 @error('user_id') is-invalid @enderror" id="user_id">
                                <option value="">Choisir un utilisateur</option>
                                @foreach($this->users as $user)
                                    <option value="{{ $user->id }}" @if($user->id == $user_id) selected @endif>{{ $user->nom }} {{ $user->prenom }} ({{ $user->username }})</option>
                                @endforeach
                            </select>
                        </div>
                        @error('user_id') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="card-footer text-right">
                        <a href="{{ route('collecteurs') }}" wire:navigate class="btn btn-secondary">Annuler</a>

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
        $('#user_id').select2({
            theme: 'bootstrap4'
        }).on('change', function () {
            @this.set('user_id', $(this).val());
        });
    });
</script>
@endpush
