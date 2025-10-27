<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Progress extends Model
{
    use HasFactory;

    protected $table = 'progress';

    protected $fillable = [
        'user_id',
        'world_id',
        'level_id',
        'score',
        'xp_earned',
        'stars',
        'time_spent',
        'completed',
        'completed_at',
    ];

    protected $casts = [
        'score' => 'integer',
        'xp_earned' => 'integer',
        'stars' => 'integer',
        'time_spent' => 'integer',
        'completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function world()
    {
        return $this->belongsTo(World::class);
    }

    public function level()
    {
        return $this->belongsTo(Level::class);
    }
}
