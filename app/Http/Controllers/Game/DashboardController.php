<?php

namespace App\Http\Controllers\Game;

use App\Http\Controllers\Controller;
use App\Services\ProgressService;

class DashboardController extends Controller
{
    public function __construct(
        private ProgressService $progressService
    ) {}

    public function index()
    {
        $user = auth()->user();

        $progressSummary = $this->progressService->getUserProgressSummary($user);

        $recentProgress = $user->progresses()
            ->with(['level', 'world'])
            ->latest()
            ->take(5)
            ->get();

        $badges = $user->badges()
            ->latest('badge_user.earned_at')
            ->take(6)
            ->get();

        return view('game.dashboard', compact(
            'user',
            'progressSummary',
            'recentProgress',
            'badges'
        ));
    }

    public function profile()
    {
        $user = auth()->user();

        $progressSummary = $this->progressService->getUserProgressSummary($user);

        $allProgress = $user->progresses()
            ->with(['level', 'world'])
            ->orderByDesc('completed_at')
            ->get();

        $badges = $user->badges()
            ->orderByDesc('badge_user.earned_at')
            ->get();

        return view('game.profile', compact(
            'user',
            'progressSummary',
            'allProgress',
            'badges'
        ));
    }
}
