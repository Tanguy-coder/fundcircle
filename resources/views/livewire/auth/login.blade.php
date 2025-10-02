<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component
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

        $this->redirect(session('url.intended', route('dashboard')), navigate: true);
    }
};
?>

<div class="w-full">
    <!-- Carte de connexion -->
    <div class="bg-white dark:bg-neutral-600 rounded-2xl shadow-xl overflow-hidden border border-sky-100 dark:border-neutral-600">
        <!-- En-tête avec gradient -->
        <div class="bg-gradient-to-r from-sky-600 to-sky-600 px-8 py-6">

            <h2 class="text-2xl mb-5  mt-5 font-semibold text-yellow-400 text-center"> Connexion à {{ config('app.name', 'Tontine') }}</h2>
            <p class="text-sky-50 text-xm text-center mt-1">Accédez à votre espace personnel</p>
        </div>

        <!-- Formulaire -->
        <div class="px-8 py-8">
            <form wire:submit="authenticate" class="space-y-6">
                <!-- Champ Login -->
                <div>
                    <label for="login" class="block text-sm font-medium text-gray-300 dark:text-gray-00 mb-2">
                        Email, Username ou Téléphone
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input
                            wire:model="login"
                            type="text"
                            id="login"
                            class="block w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-neutral-700 dark:bg-neutral-700 dark:text-white rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-transparent transition duration-200 @error('login') border-red-500 @enderror"
                            placeholder="Entrez votre identifiant"
                            required
                            autofocus
                        >
                    </div>
                    @error('login')
                        <p class="mt-2 text-sm text-red-700 dark:text-red-400 flex items-center">
                            <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Champ Mot de passe -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-2">
                        Mot de passe
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input
                            wire:model="password"
                            type="password"
                            id="password"
                            class="block w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-neutral-700 dark:bg-neutral-700 dark:text-white rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-transparent transition duration-200 @error('password') border-red-500 @enderror"
                            placeholder="Entrez votre mot de passe"
                            required
                        >
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center">
                            <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- <!-- Se souvenir de moi -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input
                            type="checkbox"
                            id="remember"
                            wire:model="remember"
                            class="h-4 w-4 text-sky-500 focus:ring-sky-500 border-gray-300 dark:border-neutral-600 dark:bg-neutral-800 rounded cursor-pointer"
                        >
                        <label for="remember" class="ml-2 block text-sm text-gray-700 dark:text-gray-300 cursor-pointer">
                            Se souvenir de moi
                        </label>
                    </div>
                    <a href="#" class="text-sm font-medium text-sky-500 hover:text-sky-600 transition duration-200">
                        Mot de passe oublié ?
                    </a>
                </div> --}}

                <!-- Bouton de connexion -->
                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-sky-700 to-sky-400 text-white font-semibold mt-4 py-4 px-4 rounded-lg hover:from-sky-600 hover:to-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 dark:ring-offset-neutral-900 transform transition duration-200 hover:scale-[1.02] active:scale-[0.98] shadow-lg hover:shadow-xl"
                >
                    Se connecter
                </button>
            </form>

            <!-- Séparateur -->
            {{-- <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300 dark:border-neutral-700"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white dark:bg-neutral-900 text-gray-500 dark:text-gray-400">Ou</span>
                    </div>
                </div>
            </div> --}}

            <!-- Lien d'inscription -->
            {{-- <div class="mt-6 text-center">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Vous n'avez pas de compte ?
                    <a href="#" class="font-medium text-sky-500 hover:text-sky-600 transition duration-200">
                        Créer un compte
                    </a>
                </p>
            </div> --}}
        </div>
    </div>
</div>
