<?php

namespace App\Http\Middleware;

use App\Services\ProgressService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckLevelAccess
{
    public function __construct(
        private ProgressService $progressService
    ) {}

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $level = $request->route('level');
        $user = auth()->user();

        if (!$level) {
            abort(404);
        }

        // Check if level is unlocked for user
        if (!$this->progressService->canAccessLevel($user, $level)) {
            return redirect()
                ->route('game.worlds.show', $level->world->slug)
                ->with('error', 'Level ini masih terkunci. Selesaikan level sebelumnya terlebih dahulu.');
        }

        return $next($request);
    }
}
