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
use App\Livewire\Pages\Membres\ViewMembres;
use App\Livewire\Pages\Membres\StoreMembres;
use App\Livewire\Pages\ActionLogs\ViewActionLogs;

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

Route::group(['middleware' => ['auth']], function () {

    Route::get('/', Dashboard::class)
    ->name('dashboard');

     // Membre Management Routes
     Route::get(('/membres'), ViewMembres::class)->name('membres')->middleware('permission:VIEW_MEMBRES');
     Route::get(('/membres/create'), StoreMembres::class)->name('membres.create')->middleware('permission:INSERT_MEMBRES');
     Route::get(('/membres/{membre}/edit'), StoreMembres::class)->name('membres.edit')->middleware('permission:UPDATE_MEMBRES');


    // Role Management Routes
    Route::get(('/roles'), ViewRoles::class)->name('roles')->middleware('permission:VIEW_ROLES');
    Route::get(('/roles/create'), StoreRoles::class)->name('roles.create')->middleware('permission:INSERT_ROLES');
    Route::get(('/roles/{id}/edit/'), StoreRoles::class)->name('roles.edit')->middleware('permission:UPDATE_ROLES');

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

// Development-only setup route (commented out for safety)
Route::get('/setup-application', function () {
    return App\Helpers\SetupHelper::setupApplication();
});
