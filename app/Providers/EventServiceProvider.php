<?php

namespace App\Providers;

use App\Listeners\LogFailedLogin;
use App\Listeners\LogSuccessfulLogout;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use App\Listeners\LogSuccessfulLogin;
use App\Models\Adhesion;
use App\Models\Collecteur;
use App\Models\Cycle;
use App\Models\Membre;
use App\Models\Role;
use App\Models\Type;
use App\Models\User;
use App\Models\Seance;
use App\Models\CollecteurProg;
use App\Models\Collecte;
use App\Models\Restitution;
use App\Observers\ModelObserver;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Login::class => [
            LogSuccessfulLogin::class,
        ],
        Failed::class => [
            LogFailedLogin::class,
        ],
        Logout::class => [
            LogSuccessfulLogout::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        Role::observe(ModelObserver::class);
        User::observe(ModelObserver::class);
        Type::observe(ModelObserver::class);
        Membre::observe(ModelObserver::class);
        Cycle::observe(ModelObserver::class);
        Collecteur::observe(ModelObserver::class);
        Adhesion::observe(ModelObserver::class);
        Seance::observe(ModelObserver::class);
        CollecteurProg::observe(ModelObserver::class);
        Collecte::observe(ModelObserver::class);
        Restitution::observe(ModelObserver::class);
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}