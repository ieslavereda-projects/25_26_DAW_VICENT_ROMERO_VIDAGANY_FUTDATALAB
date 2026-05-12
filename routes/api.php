<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MatchController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\RankingController;
use App\Http\Controllers\Api\StandingController;


Route::get('/dashboard', [DashboardController::class, 'index']);

Route::get('/matches', [MatchController::class, 'index']);

Route::get('/upcoming-matches', [MatchController::class, 'upcoming']);
Route::get('/finished-matches', [MatchController::class, 'finished']);

Route::get('/matches/upcoming', [MatchController::class, 'upcoming']);
Route::get('/matches/finished', [MatchController::class, 'finished']);

Route::get('/matches/{id}', [MatchController::class, 'show']);
Route::get('/matches/{id}/form', [MatchController::class, 'form']);
Route::get('/matches/{id}/highlighted-players', [MatchController::class, 'highlightedPlayers']);
Route::get('/matches/{id}/fantasy', [MatchController::class, 'fantasy']);
Route::get('/matches/{id}/team-stats', [MatchController::class, 'teamStats']);


Route::get('/top-scorers', [RankingController::class, 'topScorers']);
Route::get('/top-assists', [RankingController::class, 'topAssists']);

Route::get('/matches/{id}/summary', [MatchController::class, 'summary']);

Route::get('/standings', [StandingController::class, 'index']);
