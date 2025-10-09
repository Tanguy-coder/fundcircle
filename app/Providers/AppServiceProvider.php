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
        $this->app->bind(
            \App\Gateway\AdhesionRepositoryInterface::class,
            \App\Repository\AdhesionRepository::class
        );

        $this->app->bind(
            \App\Gateway\MembreRepositoryInterface::class,
            \App\Repository\MembreRepository::class
        );

        $this->app->bind(
            \App\Gateway\CollecteRepositoryInterface::class,
            \App\Repository\CollecteRepository::class
        );

        $this->app->bind(
            \App\Gateway\RestitutionRepositoryInterface::class,
            \App\Repository\RestitutionRepository::class
        );

        $this->app->bind(
            \App\Gateway\CycleRepositoryInterface::class,
            \App\Repository\CycleRepository::class
        );

        $this->app->bind(
            \App\Gateway\SeanceRepositoryInterface::class,
            \App\Repository\SeanceRepository::class
        );

        $this->app->bind(
            \App\Gateway\UserRepositoryInterface::class,
            \App\Repository\UserRepository::class
        );

        $this->app->bind(
            \App\Gateway\RoleRepositoryInterface::class,
            \App\Repository\RoleRepository::class
        );

        $this->app->bind(
            \App\Gateway\CollecteurRepositoryInterface::class,
            \App\Repository\CollecteurRepository::class
        );

        $this->app->bind(
            \App\Gateway\CollecteurProgRepositoryInterface::class,
            \App\Repository\CollecteurProgRepository::class
        );

        $this->app->bind(
            \App\Gateway\PermissionRepositoryInterface::class,
            \App\Repository\PermissionRepository::class
        );

        $this->app->bind(
            \App\Gateway\TypeRepositoryInterface::class,
            \App\Repository\TypeRepository::class
        );

        $this->app->bind(
            \App\Gateway\ActionLogRepositoryInterface::class,
            \App\Repository\ActionLogRepository::class
        );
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
