<?php

namespace App\Http\Controllers\Game;

use App\Http\Controllers\Controller;
use App\Models\Level;

class LevelController extends Controller
{
    public function show(Level $level)
    {
        $user = auth()->user();

        $level->load(['world', 'questions']);

        // Get user's progress for this level
        $progress = $user->progresses()
            ->where('level_id', $level->id)
            ->first();

        return view('game.level-intro', compact('level', 'progress', 'user'));
    }
}
