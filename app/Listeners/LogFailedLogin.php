<?php

namespace App\Listeners;

use App\Models\ActionLog;
use Illuminate\Auth\Events\Failed;
use Illuminate\Http\Request;

class LogFailedLogin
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
    public function handle(Failed $event): void
    {
        $username = $event->credentials['telephone1'] ?? 'N/A';
        $ip = $this->request->ip();
        $hostname = gethostbyaddr($ip);

        ActionLog::create([
            'username' => $username,
            'action' => 'LOGIN_FAILURE',
            'description' => "Tentative de connexion échouée pour l'utilisateur {$username} depuis l'IP {$ip} ({$hostname})",
        ]);
    }
}
