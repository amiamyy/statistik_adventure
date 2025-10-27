<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'level_id',
        'question_text',
        'question_image',
        'type',
        'difficulty',
        'score',
        'xp',
        'time_limit',
        'hint_text',
        'hint_cost',
        'explanation',
        'order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'order' => 'integer',
            'score' => 'integer',
            'xp' => 'integer',
            'time_limit' => 'integer',
            'hint_cost' => 'integer',
        ];
    }

    // Relationships
    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class)->orderBy('order');
    }

    public function userLogs()
    {
        return $this->hasMany(UserQuestionLog::class);
    }

    // Helper Methods
    public function getCorrectAnswer()
    {
        return $this->answers()->where('is_correct', true)->first();
    }

    public function isCorrect(int $answerId): bool
    {
        return $this->answers()
            ->where('id', $answerId)
            ->where('is_correct', true)
            ->exists();
    }
}
