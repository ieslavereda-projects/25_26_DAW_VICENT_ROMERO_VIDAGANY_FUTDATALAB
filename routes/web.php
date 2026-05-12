<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminMatchController;

/*
|--------------------------------------------------------------------------
| React app
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('app');
});

/*
|--------------------------------------------------------------------------
| Admin auth
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');

    /*
    |--------------------------------------------------------------------------
    | Protected admin routes
    |--------------------------------------------------------------------------
    */

    Route::middleware('auth')->group(function () {

        Route::get('/', [AdminMatchController::class, 'index'])
            ->name('dashboard');

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        Route::get('/matches/create', [AdminMatchController::class, 'create'])
            ->name('matches.create');

        Route::post('/matches', [AdminMatchController::class, 'store'])
            ->name('matches.store');
    });
});

/*
|--------------------------------------------------------------------------
| React catch-all
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

Route::get('/{any}', function () {
    return view('app');
})->where('any', '^(?!api|admin).*$');