<?php

use App\Http\Controllers\CoachController;
use App\Http\Controllers\ClubController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('coaches', CoachController::class);
Route::resource('clubs', ClubController::class);
