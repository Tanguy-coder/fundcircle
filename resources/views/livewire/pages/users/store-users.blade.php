<div>
    @include('layouts.partials.contentHeader', ['title' => 'Ajouter un utilisateur'])
    <section class="content">
        <div class="container-fluid row">
            <div class="col-md-10 offset-1">
                <div class="card card-outline card-primary shadow-xs rounded-xl">

                    <div class="card-body">
                        <form wire:submit.prevent="saveUser">
                            <div class="modal-header">
                                <h5 class="modal-title" id="userModalLabel">
                                    <i class="fas {{ $isEditMode ? 'fa-edit' : 'fa-plus-circle' }} mr-2"></i>
                                    <span>{{ $isEditMode ? 'Modifier l\'utilisateur' : 'Créer un nouvel utilisateur' }}</span>
                                </h5>
                            </div>

                            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                                <p class="text-muted mb-3">
                                    {{ $isEditMode ? 'Modifiez les détails de cet utilisateur ci-dessous' : 'Remplissez les détails pour créer un nouvel utilisateur' }}
                                </p>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nom">Nom <span class="text-danger">*</span></label>
                                            <input
                                                type="text"
                                                class="form-control @error('nom') is-invalid @enderror"
                                                id="nom"
                                                wire:model.defer="nom"
                                                required
                                            >
                                            @error('nom')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="prenom">Prénom <span class="text-danger">*</span></label>
                                            <input
                                                type="text"
                                                class="form-control @error('prenom') is-invalid @enderror"
                                                id="prenom"
                                                wire:model.defer="prenom"
                                                required
                                            >
                                            @error('prenom')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="username">Nom d'utilisateur <span class="text-danger">*</span></label>
                                            <input
                                                type="text"
                                                class="form-control @error('username') is-invalid @enderror"
                                                id="username"
                                                wire:model.defer="username"
                                                required
                                            >
                                            @error('username')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">Email</label>
                                            <input
                                                type="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                id="email"
                                                wire:model.defer="email"
                                            >
                                            @error('email')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="telephone1">Téléphone 1 <span class="text-danger">*</span></label>
                                            <input
                                                type="text"
                                                class="form-control @error('telephone1') is-invalid @enderror"
                                                id="telephone1"
                                                wire:model.defer="telephone1"
                                                required
                                            >
                                            @error('telephone1')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="telephone2">Téléphone 2</label>
                                            <input
                                                type="text"
                                                class="form-control @error('telephone2') is-invalid @enderror"
                                                id="telephone2"
                                                wire:model.defer="telephone2"
                                            >
                                            @error('telephone2')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="adresse">Adresse</label>
                                    <input
                                        type="text"
                                        class="form-control @error('adresse') is-invalid @enderror"
                                        id="adresse"
                                        wire:model.defer="adresse"
                                    >
                                    @error('adresse')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input
                                            type="checkbox"
                                            class="custom-control-input"
                                            id="is_active"
                                            wire:model.defer="is_active"
                                        >
                                        <label class="custom-control-label" for="is_active">Actif</label>
                                    </div>
                                    @error('is_active')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password">Mot de passe {{ $isEditMode ? '' : '*' }}</label>
                                            <div class="input-group">
                                                <input
                                                    type="password"
                                                    class="form-control @error('password') is-invalid @enderror"
                                                    id="password"
                                                    wire:model.defer="password"
                                                    {{ $isEditMode ? '' : 'required' }}
                                                >
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePasswordVisibility('password')">
                                                        <i class="fas fa-eye" id="togglePasswordIcon_password"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            @error('password')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password_confirmation">Confirmer le mot de passe {{ $isEditMode ? '' : '*' }}</label>
                                            <div class="input-group">
                                                <input
                                                    type="password"
                                                    class="form-control"
                                                    id="password_confirmation"
                                                    wire:model.defer="password_confirmation"
                                                    {{ $isEditMode ? '' : 'required' }}
                                                >
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePasswordVisibility('password_confirmation')">
                                                        <i class="fas fa-eye" id="togglePasswordIcon_password_confirmation"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <h6 class="mb-3 font-weight-bold">Rôles</h6>
                                    <div class="row">
                                        @foreach($this->roles as $role)
                                            <div class="col-md-4">
                                                <div class="card card-outline card-primary mb-3 role-card" wire:key="role-{{ $role->id }}">
                                                    <div class="card-body p-3">
                                                        <div class="custom-control custom-checkbox">
                                                            <input
                                                                type="checkbox"
                                                                class="custom-control-input"
                                                                id="role_{{ $role->id }}"
                                                                wire:model="selectedRoles"
                                                                value="{{ $role->id }}"
                                                            >
                                                            <label class="custom-control-label font-weight-normal" for="role_{{ $role->id }}">
                                                                {{ $role->nom }}
                                                            </label>
                                                        </div>
                                                        @if($role->description)
                                                        <p class="text-muted small mb-0 ml-4 mt-1">
                                                            {{ $role->description }}
                                                        </p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" wire:click="backtoList">
                                    <i class="fas fa-times mr-1"></i> Annuler
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas {{ $isEditMode ? 'fa-save' : 'fa-plus' }} mr-1"></i>
                                    {{ $isEditMode ? 'Mettre à jour' : 'Créer' }} l'utilisateur
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    function togglePasswordVisibility(fieldId) {
        const passwordField = document.getElementById(fieldId);
        const toggleIcon = document.getElementById('togglePasswordIcon_' + fieldId);

        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>