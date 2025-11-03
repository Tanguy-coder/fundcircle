<div>
    @include('layouts.partials.contentHeader', ['title' => 'Mon profil'])

    <section class="content">
        <div class="container-fluid row">
            <!-- User Profile Information -->
            <div class="col-12 col-lg-4">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-user mr-2"></i>Informations du Profil</h3>
                    </div>
                    <div class="card-body box-profile">
                        <div class="text-center mb-4">
                            <div class="profile-user-img-wrapper">
                                <img class="profile-user-img img-fluid img-circle elevation-2"
                                    src="https://ui-avatars.com/api/?name={{ urlencode($nom . ' ' . $prenom) }}&size=128&background=007bff&color=fff"
                                    alt="Photo de profil">
                            </div>
                        </div>

                        <h3 class="profile-username text-center">{{ $nom }} {{ $prenom }}</h3>
                        <p class="text-muted text-center">{{ '@' . $username }}</p>

                        <ul class="list-group list-group-unbordered mb-3">
                            <li class="list-group-item">
                                <b><i class="fas fa-envelope mr-2 text-primary"></i>Email</b>
                                <span class="float-right">{{ $email ?: 'Non défini' }}</span>
                            </li>
                            <li class="list-group-item">
                                <b><i class="fas fa-phone mr-2 text-success"></i>Téléphone 1</b>
                                <span class="float-right">{{ $telephone1 }}</span>
                            </li>
                            <li class="list-group-item">
                                <b><i class="fas fa-mobile-alt mr-2 text-info"></i>Téléphone 2</b>
                                <span class="float-right">{{ $telephone2 ?: 'Non défini' }}</span>
                            </li>
                            <li class="list-group-item">
                                <b><i class="fas fa-map-marker-alt mr-2 text-danger"></i>Adresse</b>
                                <span class="float-right">{{ $adresse ?: 'Non définie' }}</span>
                            </li>
                        </ul>

                        <hr>

                        <strong><i class="fas fa-user-tag mr-1"></i> Rôles</strong>
                        <p class="text-muted mt-2">
                            @forelse($user->roles as $role)
                                <span class="badge badge-primary">{{ $role->nom }}</span>
                            @empty
                                <span class="badge badge-secondary">Aucun rôle assigné</span>
                            @endforelse
                        </p>
                    </div>
                </div>
            </div>

            <!-- Change Password -->
            <div class="col-12 col-lg-8">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-lock mr-2"></i>Changer le mot de passe</h3>
                    </div>
                    <div class="card-body">
                        @if (session()->has('alert-success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="icon fas fa-check"></i>
                                {{ session('alert-success') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <form wire:submit="updatePassword">
                            <div class="form-group">
                                <label for="current_password">
                                    <i class="fas fa-key mr-1"></i>Mot de passe actuel
                                </label>
                                <div class="input-group">
                                    <input type="password"
                                        class="form-control @error('current_password') is-invalid @enderror"
                                        id="current_password" wire:model="current_password"
                                        placeholder="Entrez votre mot de passe actuel">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-secondary"
                                            onclick="togglePasswordVisibility('current_password')">
                                            <i class="fas fa-eye" id="togglePasswordIcon_current_password"></i>
                                        </button>
                                    </div>
                                    @error('current_password')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="password">
                                    <i class="fas fa-lock mr-1"></i>Nouveau mot de passe
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        id="password" wire:model="password"
                                        placeholder="Entrez le nouveau mot de passe">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-secondary"
                                            onclick="togglePasswordVisibility('password')">
                                            <i class="fas fa-eye" id="togglePasswordIcon_password"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Minimum 8 caractères recommandés
                                </small>
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation">
                                    <i class="fas fa-check-double mr-1"></i>Confirmer le nouveau mot de passe
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password_confirmation"
                                        wire:model="password_confirmation"
                                        placeholder="Confirmez le nouveau mot de passe">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-secondary"
                                            onclick="togglePasswordVisibility('password_confirmation')">
                                            <i class="fas fa-eye" id="togglePasswordIcon_password_confirmation"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-0">
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fas fa-save mr-2"></i>Changer le mot de passe
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Security Tips Card -->
                <div class="card card-danger card-outline ">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-shield-alt mr-2"></i>Conseils de sécurité</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-check text-success mr-2"></i>
                                Utilisez au moins 8 caractères
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success mr-2"></i>
                                Mélangez majuscules et minuscules
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success mr-2"></i>
                                Incluez des chiffres et des symboles
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success mr-2"></i>
                                Évitez les mots du dictionnaire
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @push('scripts')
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
    @endpush
</div>
