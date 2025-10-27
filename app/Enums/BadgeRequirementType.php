<?php

namespace App\Enums;

enum BadgeRequirementType: string
{
    case XP = 'xp';
    case COMPLETE_WORLD = 'complete_world';
    case COMPLETE_LEVEL = 'complete_level';
    case STREAK = 'streak';
    case SCORE = 'score';

    public function label(): string
    {
        return match($this) {
            self::XP => 'Total XP',
            self::COMPLETE_WORLD => 'Selesaikan Dunia',
            self::COMPLETE_LEVEL => 'Selesaikan Level',
            self::STREAK => 'Streak Harian',
            self::SCORE => 'Total Skor',
        };
    }
}
