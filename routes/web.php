<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Game\DashboardController;
use App\Http\Controllers\Game\GameplayController;
use App\Http\Controllers\Game\LeaderboardController;
use App\Http\Controllers\Game\LevelController;
use App\Http\Controllers\Game\WorldController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Game Routes (Authenticated Users)
Route::middleware(['auth'])->prefix('game')->name('game.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');

    // Worlds
    Route::get('/worlds', [WorldController::class, 'index'])->name('worlds.index');
    Route::get('/worlds/{world:slug}', [WorldController::class, 'show'])->name('worlds.show');

    // Levels
    Route::get('/levels/{level:slug}', [LevelController::class, 'show'])
        ->middleware('check.level.access')
        ->name('levels.show');

    // Gameplay
    Route::get('/play/{level:slug}', [GameplayController::class, 'start'])->name('play.start');
    Route::post('/play/{level:slug}/submit', [GameplayController::class, 'submit'])->name('play.submit');
    Route::post('/play/{level:slug}/hint', [GameplayController::class, 'useHint'])->name('play.hint');
    Route::get('/play/{level:slug}/result', [GameplayController::class, 'result'])->name('play.result');

    // Leaderboard
    Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');
    Route::get('/leaderboard/world/{world:slug}', [LeaderboardController::class, 'byWorld'])->name('leaderboard.world');
});

// Include Admin Routes
require __DIR__.'/admin.php';
