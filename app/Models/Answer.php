<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id',
        'option_text',
        'option_image',
        'is_correct',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
            'order' => 'integer',
        ];
    }

    // Relationships
    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function userLogs()
    {
        return $this->hasMany(UserQuestionLog::class);
    }
}
