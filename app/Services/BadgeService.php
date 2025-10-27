<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\Level;
use App\Models\Progress;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BadgeService
{
    /**
     * Check and award badges to user
     */
    public function checkAndAwardBadges(User $user): Collection
    {
        $newBadges = collect();

        $badges = Badge::whereDoesntHave('users', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->get();

        foreach ($badges as $badge) {
            if ($this->meetsRequirement($user, $badge)) {
                $user->badges()->attach($badge->id, [
                    'earned_at' => now()
                ]);
                $newBadges->push($badge);
            }
        }

        return $newBadges;
    }

    /**
     * Check if user meets badge requirement
     */
    private function meetsRequirement(User $user, Badge $badge): bool
    {
        return match($badge->requirement_type) {
            'xp' => $user->total_xp >= $badge->requirement_value,
            'score' => $user->total_score >= $badge->requirement_value,
            'complete_world' => $this->hasCompletedWorld($user, $badge->world_id),
            'complete_level' => $this->hasCompletedLevels($user, $badge->requirement_value),
            'streak' => $this->hasStreak($user, $badge->requirement_value),
            default => false,
        };
    }

    /**
     * Check if user has completed a specific world
     */
    private function hasCompletedWorld(User $user, ?int $worldId): bool
    {
        if (!$worldId) return false;

        $totalLevels = Level::where('world_id', $worldId)->count();
        $completedLevels = Progress::where('user_id', $user->id)
            ->where('world_id', $worldId)
            ->where('completed', true)
            ->count();

        return $totalLevels > 0 && $totalLevels === $completedLevels;
    }

    /**
     * Check if user has completed minimum number of levels
     */
    private function hasCompletedLevels(User $user, int $count): bool
    {
        return Progress::where('user_id', $user->id)
            ->where('completed', true)
            ->count() >= $count;
    }

    /**
     * Check if user has streak of consecutive days
     */
    private function hasStreak(User $user, int $days): bool
    {
        $dates = Progress::where('user_id', $user->id)
            ->selectRaw('DATE(completed_at) as date')
            ->distinct()
            ->orderByDesc('date')
            ->limit($days)
            ->pluck('date');

        if ($dates->count() < $days) {
            return false;
        }

        // Check if dates are consecutive
        for ($i = 0; $i < $days - 1; $i++) {
            $current = Carbon::parse($dates[$i]);
            $next = Carbon::parse($dates[$i + 1]);

            if ($current->diffInDays($next) !== 1) {
                return false;
            }
        }

        return true;
    }
}
