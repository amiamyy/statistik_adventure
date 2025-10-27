<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\World;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $worlds = World::all();

        // Global Badges (XP-based)
        Badge::create([
            'name' => 'Data Explorer',
            'slug' => 'data-explorer',
            'description' => 'Raih 100 XP',
            'icon' => '🔍',
            'world_id' => null,
            'requirement_type' => 'xp',
            'requirement_value' => 100,
        ]);

        Badge::create([
            'name' => 'Data Ranger',
            'slug' => 'data-ranger',
            'description' => 'Raih 200 XP',
            'icon' => '🎯',
            'world_id' => null,
            'requirement_type' => 'xp',
            'requirement_value' => 200,
        ]);

        Badge::create([
            'name' => 'Process Analyst',
            'slug' => 'process-analyst',
            'description' => 'Raih 400 XP',
            'icon' => '⚡',
            'world_id' => null,
            'requirement_type' => 'xp',
            'requirement_value' => 400,
        ]);

        Badge::create([
            'name' => 'Statistik Master',
            'slug' => 'statistik-master',
            'description' => 'Raih 1000 XP',
            'icon' => '👑',
            'world_id' => null,
            'requirement_type' => 'xp',
            'requirement_value' => 1000,
        ]);

        // Score-based Badges
        Badge::create([
            'name' => 'Score Hunter',
            'slug' => 'score-hunter',
            'description' => 'Raih total skor 1000',
            'icon' => '🏆',
            'world_id' => null,
            'requirement_type' => 'score',
            'requirement_value' => 1000,
        ]);

        Badge::create([
            'name' => 'Score Champion',
            'slug' => 'score-champion',
            'description' => 'Raih total skor 5000',
            'icon' => '🥇',
            'world_id' => null,
            'requirement_type' => 'score',
            'requirement_value' => 5000,
        ]);

        // World Completion Badges
        $dataNation = $worlds->where('slug', 'data-nation')->first();
        if ($dataNation) {
            Badge::create([
                'name' => 'Data Guardian',
                'slug' => 'data-guardian',
                'description' => 'Selesaikan semua level di Data Nation',
                'icon' => '🌏',
                'world_id' => $dataNation->id,
                'requirement_type' => 'complete_world',
                'requirement_value' => 0,
            ]);
        }

        $processCore = $worlds->where('slug', 'process-core')->first();
        if ($processCore) {
            Badge::create([
                'name' => 'Process Master',
                'slug' => 'process-master',
                'description' => 'Selesaikan semua level di Process Core',
                'icon' => '⚙️',
                'world_id' => $processCore->id,
                'requirement_type' => 'complete_world',
                'requirement_value' => 0,
            ]);
        }

        $statland = $worlds->where('slug', 'statland')->first();
        if ($statland) {
            Badge::create([
                'name' => 'Statistik Explorer',
                'slug' => 'statistik-explorer',
                'description' => 'Selesaikan semua level di StatLand',
                'icon' => '📊',
                'world_id' => $statland->id,
                'requirement_type' => 'complete_world',
                'requirement_value' => 0,
            ]);
        }

        // Level Completion Badge
        Badge::create([
            'name' => 'Completionist',
            'slug' => 'completionist',
            'description' => 'Selesaikan 10 level',
            'icon' => '✅',
            'world_id' => null,
            'requirement_type' => 'complete_level',
            'requirement_value' => 10,
        ]);

        Badge::create([
            'name' => 'Dedication',
            'slug' => 'dedication',
            'description' => 'Selesaikan 20 level',
            'icon' => '💪',
            'world_id' => null,
            'requirement_type' => 'complete_level',
            'requirement_value' => 20,
        ]);

        // Streak Badge
        Badge::create([
            'name' => 'Consistency',
            'slug' => 'consistency',
            'description' => 'Bermain 3 hari berturut-turut',
            'icon' => '🔥',
            'world_id' => null,
            'requirement_type' => 'streak',
            'requirement_value' => 3,
        ]);

        Badge::create([
            'name' => 'Dedication Master',
            'slug' => 'dedication-master',
            'description' => 'Bermain 7 hari berturut-turut',
            'icon' => '🌟',
            'world_id' => null,
            'requirement_type' => 'streak',
            'requirement_value' => 7,
        ]);
    }
}
