<?php

use App\Http\Controllers\CoachController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\MatchController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('coaches', CoachController::class);
Route::resource('clubs', ClubController::class);
Route::resource('players',PlayerController::class);
Route::resource('matches', MatchController::class);
