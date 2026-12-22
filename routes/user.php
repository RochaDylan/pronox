<?php

use App\Http\Controllers\User\GameController;
use App\Http\Controllers\User\PredictionController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\RankingController;
use Inertia\Inertia;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'can:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/games', [GameController::class, 'index'])->name('games');
    Route::get('/ranking', [RankingController::class, 'index'])->name('ranking');
    Route::get('/ranking/groups/{group}', [RankingController::class, 'show'])->name('ranking.group');
    Route::get('/groups', fn() => Inertia::render('User/Groups'))->name('groups');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');



    Route::post('/games/{game}/prediction', [PredictionController::class, 'store'])->name('games.prediction');
});
