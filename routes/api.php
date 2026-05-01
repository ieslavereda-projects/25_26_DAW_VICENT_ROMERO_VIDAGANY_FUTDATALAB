<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MatchController;
use App\Http\Controllers\Api\DashboardController;

Route::get('/matches', [MatchController::class, 'index']);
Route::get('/dashboard', [DashboardController::class, 'index']);