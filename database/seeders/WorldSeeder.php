<?php

namespace Database\Seeders;

use App\Models\World;
use Illuminate\Database\Seeder;

class WorldSeeder extends Seeder
{
    public function run(): void
    {
        $worlds = [
            [
                'name' => 'Data Nation',
                'slug' => 'data-nation',
                'description' => 'Jelajahi dunia Satu Data Indonesia. Pelajari tentang metadata, interoperabilitas, dan standarisasi data.',
                'icon' => '🌏',
                'cover_image' => 'worlds/data-nation.jpg',
                'order' => 1,
                'is_active' => true,
                'min_xp_required' => 0,
            ],
            [
                'name' => 'Process Core',
                'slug' => 'process-core',
                'description' => 'Petualangan melalui 8 fase GSBPM. Pahami seluruh proses bisnis statistik dari awal hingga akhir.',
                'icon' => '⚙️',
                'cover_image' => 'worlds/process-core.jpg',
                'order' => 2,
                'is_active' => true,
                'min_xp_required' => 200,
            ],
            [
                'name' => 'StatLand',
                'slug' => 'statland',
                'description' => 'Arena statistika dasar. Kuasai konsep-konsep fundamental statistik dengan cara yang menyenangkan.',
                'icon' => '📊',
                'cover_image' => 'worlds/statland.jpg',
                'order' => 3,
                'is_active' => true,
                'min_xp_required' => 500,
            ],
        ];

        foreach ($worlds as $world) {
            World::create($world);
        }
    }
}
