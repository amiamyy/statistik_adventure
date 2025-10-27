<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class World extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'cover_image',
        'order',
        'is_active',
        'min_xp_required',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'min_xp_required' => 'integer',
            'order' => 'integer',
        ];
    }

    // Relationships
    public function levels()
    {
        return $this->hasMany(Level::class)->orderBy('order');
    }

    public function progresses()
    {
        return $this->hasMany(Progress::class, 'world_id');
    }

    public function badges()
    {
        return $this->hasMany(Badge::class);
    }

    // Helper Methods
    public function isUnlockedFor(User $user): bool
    {
        // First world is always unlocked
        if ($this->order === 1) {
            return true;
        }

        return $user->total_xp >= $this->min_xp_required;
    }

    public function getProgressPercentageFor(User $user): int
    {
        $totalLevels = $this->levels()->count();
        if ($totalLevels === 0) return 0;

        $completedLevels = $user->progresses()
            ->where('world_id', $this->id)
            ->where('completed', true)
            ->count();

        return (int) round(($completedLevels / $totalLevels) * 100);
    }
}
