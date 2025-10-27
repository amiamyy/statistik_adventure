<?php

namespace App\Enums;

enum Difficulty: string
{
    case EASY = 'easy';
    case MEDIUM = 'medium';
    case HARD = 'hard';

    public function label(): string
    {
        return match($this) {
            self::EASY => 'Mudah',
            self::MEDIUM => 'Sedang',
            self::HARD => 'Sulit',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::EASY => 'green',
            self::MEDIUM => 'yellow',
            self::HARD => 'red',
        };
    }
}
