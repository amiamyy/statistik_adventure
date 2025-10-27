<?php

namespace App\Services;

use App\Models\Level;
use App\Models\Progress;
use App\Models\User;
use App\Models\World;

class ProgressService
{
    public function __construct(
        private ScoreService $scoreService,
        private BadgeService $badgeService
    ) {}

    /**
     * Record level completion
     */
    public function completeLevel(
        User $user,
        Level $level,
        int $score,
        int $timeTaken,
        bool $hintUsed = false
    ): Progress {
        $maxScore = $level->max_score;
        $stars = $this->scoreService->calculateStars($score, $maxScore);

        // Check if this is first completion
        $existingProgress = Progress::where('user_id', $user->id)
            ->where('level_id', $level->id)
            ->first();

        $isFirstCompletion = !$existingProgress || !$existingProgress->completed;

        $xpEarned = $this->scoreService->calculateXP(
            $level->max_xp,
            $stars,
            $isFirstCompletion
        );

        $progress = Progress::updateOrCreate(
            [
                'user_id' => $user->id,
                'level_id' => $level->id,
            ],
            [
                'world_id' => $level->world_id,
                'score' => $score,
                'xp_earned' => $xpEarned,
                'stars' => $stars,
                'time_spent' => $timeTaken,
                'completed' => true,
                'completed_at' => now(),
            ]
        );

        // Update user totals only on first completion
        if ($isFirstCompletion) {
            $user->increment('total_score', $score);
            $user->increment('total_xp', $xpEarned);
        }

        // Check for badge unlocks
        $this->badgeService->checkAndAwardBadges($user);

        // Unlock next level
        $this->unlockNextLevel($user, $level);

        return $progress;
    }

    /**
     * Check if user can access level
     */
    public function canAccessLevel(User $user, Level $level): bool
    {
        // First level is always accessible
        if ($level->order === 1) {
            return true;
        }

        // Check if previous level is completed
        if ($level->unlock_after_level_id) {
            return Progress::where('user_id', $user->id)
                ->where('level_id', $level->unlock_after_level_id)
                ->where('completed', true)
                ->exists();
        }

        // Check if previous level in order is completed
        $previousLevel = Level::where('world_id', $level->world_id)
            ->where('order', $level->order - 1)
            ->first();

        if ($previousLevel) {
            return $user->hasCompletedLevel($previousLevel);
        }

        return true;
    }

    /**
     * Unlock next level in sequence
     */
    private function unlockNextLevel(User $user, Level $level): void
    {
        $nextLevel = Level::where('world_id', $level->world_id)
            ->where('order', $level->order + 1)
            ->first();

        if ($nextLevel) {
            $user->update(['current_level_id' => $nextLevel->id]);
        } else {
            // World completed, unlock next world
            $this->unlockNextWorld($user, $level->world);
        }
    }

    /**
     * Unlock next world
     */
    private function unlockNextWorld(User $user, World $world): void
    {
        $nextWorld = World::where('order', $world->order + 1)
            ->where('min_xp_required', '<=', $user->total_xp)
            ->first();

        if ($nextWorld) {
            $user->update(['current_world_id' => $nextWorld->id]);
        }
    }

    /**
     * Get user's progress summary
     */
    public function getUserProgressSummary(User $user): array
    {
        $totalLevels = Level::count();
        $completedLevels = Progress::where('user_id', $user->id)
            ->where('completed', true)
            ->count();

        $totalStars = Progress::where('user_id', $user->id)
            ->sum('stars');

        $maxStars = $completedLevels * 3;

        return [
            'total_levels' => $totalLevels,
            'completed_levels' => $completedLevels,
            'completion_percentage' => $totalLevels > 0 ? round(($completedLevels / $totalLevels) * 100) : 0,
            'total_xp' => $user->total_xp,
            'total_score' => $user->total_score,
            'total_stars' => $totalStars,
            'max_stars' => $maxStars,
            'title' => $user->getTitle(),
            'badges_count' => $user->badges()->count(),
        ];
    }
}
