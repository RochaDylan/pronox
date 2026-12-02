<?php

use App\Http\Controllers\Admin\CompetitionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GameController;
use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/games', [GameController::class, 'index'])->name('games');
    Route::post('/games/sync', [GameController::class, 'sync'])->name('games.sync');
    Route::get('/games/{game}', [GameController::class, 'show'])->name('games.show');
    Route::patch('/games/{game}/score', [GameController::class, 'updateScore'])->name('games.score');
    Route::post('/games/{game}/recalculate', [GameController::class, 'recalculate'])->name('games.recalculate');
    Route::patch('/games/{game}/cancel', [GameController::class, 'cancel'])->name('games.cancel');

    Route::get('/groups', [GroupController::class, 'index'])->name('groups');
    Route::get('/groups/{group}', [GroupController::class, 'show'])->name('groups.show');
    Route::delete('/groups/{group}', [GroupController::class, 'destroy'])->name('groups.destroy');

    Route::get('/competitions', [CompetitionController::class, 'index'])->name('competitions');

    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::patch('/users/{user}/role', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});
