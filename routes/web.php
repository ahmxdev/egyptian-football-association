<?php

use App\Http\Controllers\ClubController;
use App\Http\Controllers\CoachController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\PlayerController;
use App\Models\Club;
use App\Models\Coach;
use App\Models\Player;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard', [
        'clubCount' => Club::count(),
        'playerCount' => Player::count(),
        'coachCount' => Coach::count(),
    ]);
})->name('dashboard');

Route::resource('coaches', CoachController::class);
Route::resource('clubs', ClubController::class);
Route::resource('players', PlayerController::class);
Route::resource('matches', MatchController::class);