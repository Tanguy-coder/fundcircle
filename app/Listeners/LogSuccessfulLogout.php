<?php

namespace App\Listeners;

use App\Models\ActionLog;
use Illuminate\Auth\Events\Logout;
use Illuminate\Http\Request;

class LogSuccessfulLogout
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
    public function handle(Logout $event): void
    {
        if ($event->user) {
            $username = $event->user->telephone1 ?? $event->user->email;
            $ip = $this->request->ip();
            $hostname = gethostbyaddr($ip);

            ActionLog::create([
                'username' => $username,
                'action' => 'LOGOUT_SUCCESS',
                'description' => "L'utilisateur {$username} s'est déconnecté avec succès depuis l'IP {$ip} ({$hostname})",
            ]);
        }
    }
}
