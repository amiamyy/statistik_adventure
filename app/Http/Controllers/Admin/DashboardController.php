<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Level;
use App\Models\Progress;
use App\Models\Question;
use App\Models\User;
use App\Models\World;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_worlds' => World::count(),
            'total_levels' => Level::count(),
            'total_questions' => Question::count(),
            'total_completions' => Progress::where('completed', true)->count(),
        ];

        // User activity last 7 days
        $userActivity = Progress::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top players
        $topPlayers = User::where('role', 'user')
            ->orderByDesc('total_xp')
            ->take(5)
            ->get();

        // World completion rates
        $worlds = World::withCount([
            'levels',
            'progresses as completed_count' => function ($query) {
                $query->where('completed', true);
            }
        ])->get();

        return view('admin.dashboard', compact('stats', 'userActivity', 'topPlayers', 'worlds'));
    }
}
