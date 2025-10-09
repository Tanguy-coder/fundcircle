<?php

namespace App\Providers;

use App\Models\Adhesion;
use App\Models\Collecte;
use App\Models\Collecteur;
use App\Models\CollecteurProg;
use App\Models\Cycle;
use App\Models\Membre;
use App\Models\Permission;
use App\Models\PermissionRole;
use App\Models\Restitution;
use App\Models\Role;
use App\Models\RoleUser;
use App\Models\Seance;
use App\Models\Type;
use App\Models\User;
use App\Observers\ModelObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Adhesion::observe(ModelObserver::class);
        Collecte::observe(ModelObserver::class);
        Collecteur::observe(ModelObserver::class);
        CollecteurProg::observe(ModelObserver::class);
        Cycle::observe(ModelObserver::class);
        Membre::observe(ModelObserver::class);
        Permission::observe(ModelObserver::class);
        PermissionRole::observe(ModelObserver::class);
        Restitution::observe(ModelObserver::class);
        Role::observe(ModelObserver::class);
        RoleUser::observe(ModelObserver::class);
        Seance::observe(ModelObserver::class);
        Type::observe(ModelObserver::class);
        User::observe(ModelObserver::class);
    }
}
