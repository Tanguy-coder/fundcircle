<?php

namespace App\Providers;

use App\Models\Adhesion;
use App\Models\Collecteur;
use App\Models\Role;
use App\Models\Type;
use App\Models\User;
use App\Policies\AdhesionPolicy;
use App\Policies\CollecteurPolicy;
use App\Policies\RolePolicy;
use App\Policies\TypePolicy;
use App\Policies\UserPolicy;
use App\Models\Seance;
use App\Policies\SeancePolicy;
use App\Models\CollecteurProg;
use App\Policies\ProgCollecteurPolicy;
use App\Models\Collecte;
use App\Policies\CollectePolicy;
use App\Models\Restitution;
use App\Policies\RestitutionPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Role::class => RolePolicy::class,
        User::class => UserPolicy::class,
        Type::class => TypePolicy::class,
        Collecteur::class => CollecteurPolicy::class,
        Adhesion::class => AdhesionPolicy::class,
        Seance::class => SeancePolicy::class,
        CollecteurProg::class => ProgCollecteurPolicy::class,
        Collecte::class => CollectePolicy::class,
        Restitution::class => RestitutionPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Register policies (already done via $policies property)

        // Define a 'before' Gate hook to check permissions via the User model
        Gate::before(function (User $user, string $ability) {
            if (method_exists($user, 'hasPermissionTo')) {
                return $user->hasPermissionTo($ability) ?: null;
            }
        });
    }
}