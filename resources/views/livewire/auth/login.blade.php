<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Volt\Component;

new #[Layout('layouts.base')] class extends Component
{
    #[Rule('required|string')]
    public string $login = '';

    #[Rule('required|string')]
    public string $password = '';

    #[Rule('boolean')]
    public bool $remember = false;

    /**
     * Handle an incoming authentication request.
     */
    public function authenticate(): void
    {
        $this->validate();

        $loginField = filter_var($this->login, FILTER_VALIDATE_EMAIL) ? 'email' : (is_numeric($this->login) ? 'telephone1' : 'username');

        $credentials = [
            $loginField => $this->login,
            'password' => $this->password,
        ];

        if (!Auth::attempt($credentials, $this->remember)) {
            // Try telephone2 if telephone1 failed
            if ($loginField === 'telephone1' && Auth::attempt(['telephone2' => $this->login, 'password' => $this->password], $this->remember)) {
                // Success on telephone2
            } else {
                throw ValidationException::withMessages([
                    'login' => __('auth.failed'),
                ]);
                return;
            }
        }

        session()->regenerate();

        $this->redirect(session('url.intended', route('dashboard')), navigate: false);
    }
};
?>

<div class="login-box animate__animated hover-animate ">
    <!-- Carte de connexion -->
    <div class="card shadow-lg border-info bounce">
        <!-- En-tête avec gradient -->
        <div class="card-header bg-info text-white text-center py-4" style="background: linear-gradient(to right, #0891b2, #083eb2) !important;">
            <i class="fas fa-hand-holding-usd rounded-br-full brand-image  text-yellow-600" style="font-size: 55px; "></i>
            <h2 class="h4 mb-3 mt-3 font-weight-semibold text-warning">Connexion à {{ config('app.name', 'Tontine') }}</h2>
            <p class="mb-0 small">Accédez à votre espace personnel</p>
        </div>

        <!-- Formulaire -->
        <div class="card-body p-4 ">
            <form wire:submit="authenticate">
                <!-- Champ Login -->
                <div class="form-group mb-4">
                    <label for="login" class="font-weight-medium small">
                        Email, Username ou Téléphone
                    </label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-light">
                                <svg class="text-info" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </span>
                        </div>
                        <input
                            wire:model="login"
                            type="text"
                            id="login"
                            class="form-control @error('login') is-invalid @enderror"
                            placeholder="Entrez votre identifiant"
                            required
                            autofocus
                        >
                        @error('login')
                            <div class="invalid-feedback d-block">
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20" class="d-inline mr-1">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Champ Mot de passe -->
                <div class="form-group mb-4">
                    <label for="password" class="font-weight-medium small">
                        Mot de passe
                    </label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-light">
                                <svg class="text-info" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </span>
                        </div>
                        <input
                            wire:model="password"
                            type="password"
                            id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Entrez votre mot de passe"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback d-block">
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20" class="d-inline mr-1">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>


                <!-- Bouton de connexion -->
                <button
                    type="submit"
                    class="btn btn-info btn-block btn-lg mt-4 shadow font-weight-semibold"
                    style="background: linear-gradient(to right, #0e7490, #383bf8) !important; border: none;"
                >
                    Se connecter
                </button>
            </form>


        </div>
    </div>
</div>


