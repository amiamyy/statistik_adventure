<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LevelController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WorldController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'is.admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Worlds
    Route::resource('worlds', WorldController::class);
    Route::patch('worlds/{world}/toggle-active', [WorldController::class, 'toggleActive'])->name('worlds.toggle-active');

    // Levels
    Route::resource('levels', LevelController::class);
    Route::patch('levels/{level}/toggle-active', [LevelController::class, 'toggleActive'])->name('levels.toggle-active');

    // Questions
    Route::resource('questions', QuestionController::class);
    Route::patch('questions/{question}/toggle-active', [QuestionController::class, 'toggleActive'])->name('questions.toggle-active');

    // Users
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});
