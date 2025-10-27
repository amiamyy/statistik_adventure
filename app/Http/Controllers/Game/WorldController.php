<?php

namespace App\Http\Controllers\Game;

use App\Http\Controllers\Controller;
use App\Models\World;

class WorldController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $worlds = World::with('levels')
            ->where('is_active', true)
            ->orderBy('order')
            ->get()
            ->map(function ($world) use ($user) {
                $world->is_unlocked = $world->isUnlockedFor($user);
                $world->progress_percentage = $world->getProgressPercentageFor($user);
                return $world;
            });

        return view('game.world-map', compact('worlds', 'user'));
    }

    public function show(World $world)
    {
        $user = auth()->user();

        // Check if world is unlocked
        if (!$world->isUnlockedFor($user)) {
            return redirect()->route('game.worlds.index')
                ->with('error', 'Dunia ini masih terkunci. Kumpulkan lebih banyak XP!');
        }

        $levels = $world->levels()
            ->where('is_active', true)
            ->orderBy('order')
            ->get()
            ->map(function ($level) use ($user) {
                $level->is_unlocked = $level->isUnlockedFor($user);
                $level->stars = $level->getStarsFor($user);
                $level->is_completed = $user->hasCompletedLevel($level);
                return $level;
            });

        $progressPercentage = $world->getProgressPercentageFor($user);

        return view('game.level-selection', compact('world', 'levels', 'progressPercentage', 'user'));
    }
}
