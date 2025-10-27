<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'role',
        'total_xp',
        'total_score',
        'current_world_id',
        'current_level_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'total_xp' => 'integer',
            'total_score' => 'integer',
        ];
    }

    // Relationships
    public function progresses()
    {
        return $this->hasMany(Progress::class, 'user_id');
    }

    public function badges()
    {
        return $this->belongsToMany(Badge::class, 'badge_user')
            ->withTimestamps()
            ->withPivot('earned_at');
    }

    public function currentWorld()
    {
        return $this->belongsTo(World::class, 'current_world_id');
    }

    public function currentLevel()
    {
        return $this->belongsTo(Level::class, 'current_level_id');
    }

    public function questionLogs()
    {
        return $this->hasMany(UserQuestionLog::class);
    }

    // Helper Methods
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function getTitle(): string
    {
        if ($this->total_xp >= 400) return 'Statistik Master';
        if ($this->total_xp >= 201) return 'Process Analyst';
        if ($this->total_xp >= 101) return 'Data Ranger';
        return 'Data Explorer';
    }

    public function hasCompletedLevel(Level $level): bool
    {
        return $this->progresses()
            ->where('level_id', $level->id)
            ->where('completed', true)
            ->exists();
    }

    public function hasCompletedWorld(World $world): bool
    {
        $totalLevels = $world->levels()->count();
        $completedLevels = $this->progresses()
            ->where('world_id', $world->id)
            ->where('completed', true)
            ->count();

        return $totalLevels > 0 && $totalLevels === $completedLevels;
    }
}
