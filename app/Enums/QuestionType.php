<?php

namespace App\Enums;

enum QuestionType: string
{
    case MULTIPLE_CHOICE = 'multiple_choice';
    case TRUE_FALSE = 'true_false';
    case DRAG_DROP = 'drag_drop';
    case MATCHING = 'matching';

    public function label(): string
    {
        return match($this) {
            self::MULTIPLE_CHOICE => 'Pilihan Ganda',
            self::TRUE_FALSE => 'Benar/Salah',
            self::DRAG_DROP => 'Drag & Drop',
            self::MATCHING => 'Mencocokkan',
        };
    }
}
