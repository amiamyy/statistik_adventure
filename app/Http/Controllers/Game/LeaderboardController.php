<?php

namespace App\Http\Controllers\Game;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\World;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'xp'); // xp, score, or stars

        $query = User::where('role', 'user');

        switch ($filter) {
            case 'score':
                $query->orderByDesc('total_score');
                break;
            case 'xp':
            default:
                $query->orderByDesc('total_xp');
                break;
        }

        $topPlayers = $query->take(50)->get()->map(function ($user, $index) {
            $user->rank = $index + 1;
            $user->title = $user->getTitle();
            return $user;
        });

        $currentUser = auth()->user();
        $currentUserRank = User::where('role', 'user')
            ->where('total_xp', '>', $currentUser->total_xp)
            ->count() + 1;

        return view('game.leaderboard', compact('topPlayers', 'currentUser', 'currentUserRank', 'filter'));
    }

    public function byWorld(World $world)
    {
        $topPlayers = User::where('role', 'user')
            ->withSum(['progresses as world_score' => function ($query) use ($world) {
                $query->where('world_id', $world->id);
            }], 'score')
            ->orderByDesc('world_score')
            ->take(50)
            ->get()
            ->map(function ($user, $index) {
                $user->rank = $index + 1;
                return $user;
            });

        return view('game.leaderboard-world', compact('topPlayers', 'world'));
    }
}
