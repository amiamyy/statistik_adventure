<?php

namespace App\Services;

class ScoreService
{
    /**
     * Calculate score based on performance
     */
    public function calculateScore(
        int $baseScore,
        int $timeTaken,
        int $timeLimit,
        bool $hintUsed
    ): int {
        $score = $baseScore;

        // Time bonus: faster = more points
        $timePercentage = ($timeTaken / $timeLimit) * 100;
        if ($timePercentage <= 30) {
            $score *= 1.5; // 50% bonus
        } elseif ($timePercentage <= 50) {
            $score *= 1.25; // 25% bonus
        }

        // Hint penalty
        if ($hintUsed) {
            $score *= 0.8; // 20% penalty
        }

        return (int) round($score);
    }

    /**
     * Calculate stars based on performance
     */
    public function calculateStars(int $totalScore, int $maxScore): int
    {
        if ($maxScore === 0) return 0;

        $percentage = ($totalScore / $maxScore) * 100;

        if ($percentage >= 90) return 3;
        if ($percentage >= 70) return 2;
        if ($percentage >= 50) return 1;

        return 0;
    }

    /**
     * Calculate XP earned
     */
    public function calculateXP(
        int $baseXP,
        int $stars,
        bool $firstCompletion
    ): int {
        $xp = $baseXP;

        // Star multiplier
        $xp *= (1 + ($stars * 0.2)); // +20% per star

        // First completion bonus
        if ($firstCompletion) {
            $xp *= 1.5; // 50% bonus
        }

        return (int) round($xp);
    }
}
