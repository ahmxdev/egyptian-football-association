<?php

use App\Http\Controllers\ClubController;
use App\Http\Controllers\CoachController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\DashboardController;
use App\Models\Club;
use App\Models\Coach;
use App\Models\Player;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('coaches', CoachController::class);
Route::resource('clubs', ClubController::class);
Route::resource('players', PlayerController::class);
Route::resource('matches', MatchController::class);