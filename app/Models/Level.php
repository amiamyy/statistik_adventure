<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    use HasFactory;

    protected $fillable = [
        'world_id',
        'title',
        'slug',
        'description',
        'story_intro',
        'difficulty',
        'order',
        'max_score',
        'max_xp',
        'time_limit',
        'is_active',
        'unlock_after_level_id',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'order' => 'integer',
            'max_score' => 'integer',
            'max_xp' => 'integer',
            'time_limit' => 'integer',
        ];
    }

    // Relationships
    public function world()
    {
        return $this->belongsTo(World::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }

    public function progresses()
    {
        return $this->hasMany(Progress::class, 'level_id');
    }

    public function unlockAfterLevel()
    {
        return $this->belongsTo(Level::class, 'unlock_after_level_id');
    }

    // Helper Methods
    public function isUnlockedFor(User $user): bool
    {
        // First level is always unlocked
        if ($this->order === 1) {
            return true;
        }

        // Check if previous level is completed
        if ($this->unlock_after_level_id) {
            return $user->progresses()
                ->where('level_id', $this->unlock_after_level_id)
                ->where('completed', true)
                ->exists();
        }

        // Check if previous level in order is completed
        $previousLevel = Level::where('world_id', $this->world_id)
            ->where('order', $this->order - 1)
            ->first();

        if ($previousLevel) {
            return $user->hasCompletedLevel($previousLevel);
        }

        return true;
    }

    public function getStarsFor(User $user): int
    {
        $progress = $user->progresses()
            ->where('level_id', $this->id)
            ->first();

        return $progress ? $progress->stars : 0;
    }
}
