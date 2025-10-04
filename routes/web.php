<?php

use App\Livewire\Pages\Dashboard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Livewire\Pages\Roles\ViewRoles;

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

    // Role Management Routes
    Route::get(('/roles'), ViewRoles::class)->name('roles')->middleware('permission:VIEW_ROLES');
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

    // // Role Management Routes
    // Route::get('/roles', function () {
    //     return redirect()->route('roles.manage');
    // })->name('roles.index');

    // Route::get('/roles/{role?}/manage', App\Livewire\Pages\Role\RoleManager::class)
    //     ->middleware('permission:MANAGE_ROLES')
    // Role Management Routes

});

require __DIR__.'/auth.php';

// Development-only setup route (commented out for safety)
// Route::get('/setup-application', function () {
//     return App\Helpers\SetupHelper::setupApplication();
// });
