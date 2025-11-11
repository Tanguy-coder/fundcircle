<?php

use App\Livewire\Pages\Dashboard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Livewire\Pages\Roles\ViewRoles;
use App\Livewire\Pages\Roles\StoreRoles;
use App\Livewire\Pages\Users\ViewUsers;
use App\Livewire\Pages\Users\StoreUsers;
use App\Livewire\Pages\Users\ProfilUsers;
use App\Livewire\Pages\Membres\ViewMembres;
use App\Livewire\Pages\Membres\StoreMembres;
use App\Livewire\Pages\ActionLogs\ViewActionLogs;
use App\Livewire\Pages\Cycles\ViewCycles;
use App\Livewire\Pages\Cycles\StoreCycles;
use App\Livewire\Pages\Seances\ViewSeances;
use App\Livewire\Pages\Seances\StoreSeances;
use App\Livewire\Pages\Collectes\ViewCollectes; // Added
use App\Livewire\Pages\Collectes\StoreCollectes; // Added
use App\Livewire\Pages\Collectes\VerifyCollectes;
use App\Livewire\Pages\Collectes\EditCollectes; // Added
use App\Http\Controllers\PdfController;

use Illuminate\Support\Facades\Artisan;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// The main dashboard route, protected by auth middleware
// Route::get('/', Dashboard::class)
//     ->middleware(['auth'])
//     ->name('dashboard');


Route::get('/clear-all', function () {
    // Vérifie un token simple pour limiter l'accès
    if (request()->query('key') !== env('CLEAR_CACHE_KEY')) {
        abort(403, 'Unauthorized');
    }

    // Exécuter les commandes artisan
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');

     // Optimiser l'application
    Artisan::call('optimize');
    Artisan::call('config:cache');

    return "Caches cleared successfully!";
});

Route::get('/link-storage', function () {
    Artisan::call('storage:link');
    return 'Lien storage créé avec succès';
});


Route::group(['middleware' => ['auth']], function () {

    Route::get('/', Dashboard::class)
    ->name('dashboard');

    // User Profile Route
    Route::get('/profil', ProfilUsers::class)->name('profil');

    // Membre Management Routes
    Route::get(('/membres'), ViewMembres::class)->name('membres')->middleware('permission:VIEW_MEMBRES');
    Route::get(('/membres/create'), StoreMembres::class)->name('membres.create')->middleware('permission:INSERT_MEMBRES');
    Route::get(('/membres/{id}/edit/'), StoreMembres::class)->name('membres.edit')->middleware('permission:UPDATE_MEMBRES');

    // Seance Management Routes
    Route::get(('/seances'), ViewSeances::class)->name('seances')->middleware('permission:VIEW_SEANCES');
    Route::get(('/seances/create'), StoreSeances::class)->name('seances.create')->middleware('permission:INSERT_SEANCES');
    Route::get(('/seances/{id}/edit'), StoreSeances::class)->name('seances.edit')->middleware('permission:UPDATE_SEANCES');

    // Cycle Management Routes
    Route::get(('/cycles'), ViewCycles::class)->name('cycles')->middleware('permission:VIEW_CYCLES');
    Route::get(('/cycles/create'), StoreCycles::class)->name('cycles.create')->middleware('permission:INSERT_CYCLES');
    Route::get(('/cycles/{id}/edit'), StoreCycles::class)->name('cycles.edit')->middleware('permission:UPDATE_CYCLES');
    Route::get(('/cycles/{cycle}/recap-pdf'), [PdfController::class, 'generateCycleRecap'])->name('cycles.recap-pdf')->middleware('permission:VIEW_CYCLES');

    // Role Management Routes
    Route::get(('/roles'), ViewRoles::class)->name('roles')->middleware('permission:VIEW_ROLES');
    Route::get(('/roles/create'), StoreRoles::class)->name('roles.create')->middleware('permission:INSERT_ROLES');
    Route::get(('/roles/{id}/edit'), StoreRoles::class)->name('roles.edit')->middleware('permission:UPDATE_ROLES');

    // User Management Routes
    Route::get(('/users'), ViewUsers::class)->name('users')->middleware('permission:VIEW_USERS');
    Route::get(('/users/create'), StoreUsers::class)->name('users.create')->middleware('permission:INSERT_USERS');
    Route::get(('/users/{userId}/edit'), StoreUsers::class)->name('users.edit')->middleware('permission:UPDATE_USERS');

    // Type Management Routes
    Route::get(('/types'), \App\Livewire\Pages\Types\ViewTypes::class)->name('types')->middleware('permission:VIEW_TYPES');
    Route::get(('/types/create'), \App\Livewire\Pages\Types\StoreTypes::class)->name('types.create')->middleware('permission:INSERT_TYPES');
    Route::get(('/types/{id}/edit'), \App\Livewire\Pages\Types\StoreTypes::class)->name('types.edit')->middleware('permission:UPDATE_TYPES');

    // Collecteur Management Routes
    Route::get(('/collecteurs'), \App\Livewire\Pages\Collecteurs\ViewCollecteurs::class)->name('collecteurs')->middleware('permission:VIEW_COLLECTEURS');
    Route::get(('/collecteurs/create'), \App\Livewire\Pages\Collecteurs\StoreCollecteurs::class)->name('collecteurs.create')->middleware('permission:INSERT_COLLECTEURS');
    Route::get(('/collecteurs/{id}/edit'), \App\Livewire\Pages\Collecteurs\StoreCollecteurs::class)->name('collecteurs.edit')->middleware('permission:UPDATE_COLLECTEURS');

    // Adhesion Management Routes
    Route::get(('/adhesions'), \App\Livewire\Pages\Adhesions\ViewAdhesions::class)->name('adhesions')->middleware('permission:VIEW_ADHESIONS');
    Route::get(('/adhesions/create'), \App\Livewire\Pages\Adhesions\StoreAdhesions::class)->name('adhesions.create')->middleware('permission:INSERT_ADHESIONS');
    Route::get(('/adhesions/{id}/edit'), \App\Livewire\Pages\Adhesions\StoreAdhesions::class)->name('adhesions.edit')->middleware('permission:UPDATE_ADHESIONS');
    Route::get('/adhesions/releve-pdf', [PdfController::class, 'generateReleveCotisation'])->name('adhesions.releve-pdf')->middleware('permission:VIEW_ADHESIONS');

    // Seance Management Routes
    Route::get(('/seances'), \App\Livewire\Pages\Seances\ViewSeances::class)->name('seances')->middleware('permission:VIEW_SEANCES');
    Route::get(('/seances/create'), \App\Livewire\Pages\Seances\StoreSeances::class)->name('seances.create')->middleware('permission:INSERT_SEANCES');
    Route::get(('/seances/{id}/edit'), \App\Livewire\Pages\Seances\StoreSeances::class)->name('seances.edit')->middleware('permission:UPDATE_SEANCES');

    // Prog Collecteurs Management Routes
    Route::get(('/prog-collecteurs'), \App\Livewire\Pages\ProgCollecteurs\ViewProgCollecteurs::class)->name('prog-collecteurs')->middleware('permission:VIEW_COLLECTEUR_PROGS');
    Route::get(('/prog-collecteurs/create'), \App\Livewire\Pages\ProgCollecteurs\StoreProgCollecteurs::class)->name('prog-collecteurs.create')->middleware('permission:INSERT_COLLECTEUR_PROGS');
    Route::get(('/prog-collecteurs/{id}/edit'), \App\Livewire\Pages\ProgCollecteurs\StoreProgCollecteurs::class)->name('prog-collecteurs.edit')->middleware('permission:UPDATE_COLLECTEUR_PROGS');

    // Collectes Management Routes
    Route::get(('/collectes'),ViewCollectes::class)->name('collectes')->middleware('permission:VIEW_COLLECTES');
    Route::get(('/collectes/create'), StoreCollectes::class)->name('collectes.create')->middleware('permission:INSERT_COLLECTES');
    Route::get(('/collectes/{id}/edit'), StoreCollectes::class)->name('collectes.edit')->middleware('permission:UPDATE_COLLECTES');
    Route::get(('/collectes/verify'), VerifyCollectes::class)->name('collectes.verify')->middleware('permission:VIEW_COLLECTES');
    Route::get('/collectes/fiche-mensuelle-pdf', [PdfController::class, 'generateMonthlySheet'])->name('collectes.monthly-sheet-pdf')->middleware('permission:VIEW_COLLECTES');

    // Restitutions Management Routes
    Route::get(('/restitutions'), \App\Livewire\Pages\Restitutions\ViewRestitutions::class)->name('restitutions')->middleware('permission:VIEW_RESTITUTIONS');
    Route::get(('/restitutions/create'), \App\Livewire\Pages\Restitutions\StoreRestitutions::class)->name('restitutions.create')->middleware('permission:INSERT_RESTITUTIONS');
    Route::get(('/restitutions/{id}/edit'), \App\Livewire\Pages\Restitutions\StoreRestitutions::class)->name('restitutions.edit')->middleware('permission:UPDATE_RESTITUTIONS');


    // Action Log Management Routes
    Route::get(('/action-logs'), ViewActionLogs::class)->name('action-logs')->middleware('permission:VIEW_ACTION_LOGS');
});




// Logout route
Route::post('logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Other authenticated routes
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');


});

require __DIR__.'/auth.php';

// Route pour les informations de la structure
Route::get('/structure/edit', \App\Livewire\Settings\StructureForm::class)->name('structure.edit');


// Development-only setup route (commented out for safety)
Route::get('/setup-application', function () {
    return App\Helpers\SetupHelper::setupApplication();
});
