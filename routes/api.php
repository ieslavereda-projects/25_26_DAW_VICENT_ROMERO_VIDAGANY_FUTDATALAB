<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\MatchController;

Route::prefix('dashboard')->group(function () {

    Route::get('/', [DashboardController::class, 'index']);

});

Route::prefix('matches')->group(function () {

    Route::get('/', [MatchController::class, 'index']);

    Route::get('/upcoming', [MatchController::class, 'upcoming']);

    Route::get('/finished', [MatchController::class, 'finished']);

    Route::get('/{id}', [MatchController::class, 'show']);

    Route::get('/{id}/form', [MatchController::class, 'form']);

    Route::get('/{id}/highlighted-players', [MatchController::class, 'highlightedPlayers']);

    Route::get('/{id}/fantasy', [MatchController::class, 'fantasy']);

    Route::get('/{id}/team-stats', [MatchController::class, 'teamStats']);
});