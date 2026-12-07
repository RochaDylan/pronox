<?php

use App\Http\Controllers\User\GameController;
use App\Http\Controllers\User\PredictionController;
use Inertia\Inertia;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'can:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/games', [GameController::class, 'index'])->name('games');
    Route::get('/ranking', fn() => Inertia::render('User/Ranking'))->name('ranking');
    Route::get('/groups', fn() => Inertia::render('User/Groups'))->name('groups');
    Route::get('/profile', fn() => Inertia::render('User/Profile'))->name('profile');


    Route::post('/games/{game}/prediction', [PredictionController::class, 'store'])->name('games.prediction');
});
