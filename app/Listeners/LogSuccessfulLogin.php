<?php

namespace App\Listeners;

use App\Models\ActionLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;

class LogSuccessfulLogin
{
    /**
     * Create the event listener.
     */
    public function __construct(private Request $request)
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Login $event): void
    {
        $username = $event->user->telephone1 ?? $event->user->email;
        $ip = $this->request->ip();
        $hostname = gethostbyaddr($ip);

        ActionLog::create([
            'username' => $username,
            'action' => 'LOGIN_SUCCESS',
            'description' => "L'utilisateur {$username} s'est connecté avec succès depuis l'IP {$ip} ({$hostname})",
        ]);

        session()->flash('alert-success', 'Connexion réussie !');
    }
}
