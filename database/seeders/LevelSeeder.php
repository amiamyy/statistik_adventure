<?php

namespace Database\Seeders;

use App\Models\Level;
use App\Models\World;
use Illuminate\Database\Seeder;

class LevelSeeder extends Seeder
{
    public function run(): void
    {
        $worlds = World::all();

        // Data Nation Levels
        $dataNation = $worlds->where('slug', 'data-nation')->first();
        if ($dataNation) {
            $this->createDataNationLevels($dataNation->id);
        }

        // Process Core Levels
        $processCore = $worlds->where('slug', 'process-core')->first();
        if ($processCore) {
            $this->createProcessCoreLevels($processCore->id);
        }

        // StatLand Levels
        $statland = $worlds->where('slug', 'statland')->first();
        if ($statland) {
            $this->createStatLandLevels($statland->id);
        }
    }

    private function createDataNationLevels(int $worldId): void
    {
        $levels = [
            [
                'title' => 'Pengenalan Satu Data Indonesia',
                'slug' => 'pengenalan-satu-data-indonesia',
                'description' => 'Memahami konsep dasar Satu Data Indonesia',
                'story_intro' => 'Selamat datang di Data Nation! Mari mulai perjalanan kita dengan memahami apa itu Satu Data Indonesia.',
                'difficulty' => 'easy',
                'order' => 1,
                'max_score' => 100,
                'max_xp' => 30,
                'time_limit' => 300,
            ],
            [
                'title' => 'Metadata dan Standarisasi',
                'slug' => 'metadata-dan-standarisasi',
                'description' => 'Pelajari pentingnya metadata dalam pengelolaan data',
                'story_intro' => 'Metadata adalah kunci untuk memahami data. Mari pelajari lebih dalam!',
                'difficulty' => 'easy',
                'order' => 2,
                'max_score' => 150,
                'max_xp' => 40,
                'time_limit' => 400,
            ],
            [
                'title' => 'Interoperabilitas Data',
                'slug' => 'interoperabilitas-data',
                'description' => 'Memahami bagaimana data dapat saling terhubung',
                'story_intro' => 'Data dari berbagai instansi harus bisa berkomunikasi. Bagaimana caranya?',
                'difficulty' => 'medium',
                'order' => 3,
                'max_score' => 200,
                'max_xp' => 50,
                'time_limit' => 500,
            ],
            [
                'title' => 'Kode Referensi dan Klasifikasi',
                'slug' => 'kode-referensi-dan-klasifikasi',
                'description' => 'Pelajari sistem kode referensi data nasional',
                'story_intro' => 'Kode referensi memastikan keseragaman data di seluruh Indonesia.',
                'difficulty' => 'medium',
                'order' => 4,
                'max_score' => 250,
                'max_xp' => 60,
                'time_limit' => 600,
            ],
            [
                'title' => 'Berbagi Pakai Data',
                'slug' => 'berbagi-pakai-data',
                'description' => 'Implementasi berbagi pakai data antar instansi',
                'story_intro' => 'Saatnya menerapkan semua yang telah dipelajari!',
                'difficulty' => 'hard',
                'order' => 5,
                'max_score' => 300,
                'max_xp' => 70,
                'time_limit' => 700,
            ],
        ];

        foreach ($levels as $level) {
            Level::create(array_merge($level, ['world_id' => $worldId]));
        }
    }

    private function createProcessCoreLevels(int $worldId): void
    {
        $levels = [
            [
                'title' => 'Fase 1: Specify Needs',
                'slug' => 'fase-1-specify-needs',
                'description' => 'Identifikasi kebutuhan data statistik',
                'story_intro' => 'Setiap proses statistik dimulai dari kebutuhan. Mari identifikasi!',
                'difficulty' => 'easy',
                'order' => 1,
                'max_score' => 100,
                'max_xp' => 40,
                'time_limit' => 400,
            ],
            [
                'title' => 'Fase 2: Design',
                'slug' => 'fase-2-design',
                'description' => 'Merancang metodologi dan instrumen pengumpulan data',
                'story_intro' => 'Desain yang baik adalah kunci keberhasilan survei.',
                'difficulty' => 'easy',
                'order' => 2,
                'max_score' => 120,
                'max_xp' => 45,
                'time_limit' => 450,
            ],
            [
                'title' => 'Fase 3: Build',
                'slug' => 'fase-3-build',
                'description' => 'Membangun dan menguji instrumen',
                'story_intro' => 'Waktunya membangun instrumen pengumpulan data!',
                'difficulty' => 'medium',
                'order' => 3,
                'max_score' => 150,
                'max_xp' => 50,
                'time_limit' => 500,
            ],
            [
                'title' => 'Fase 4: Collect',
                'slug' => 'fase-4-collect',
                'description' => 'Pengumpulan data di lapangan',
                'story_intro' => 'Fase pengumpulan adalah momen krusial!',
                'difficulty' => 'medium',
                'order' => 4,
                'max_score' => 180,
                'max_xp' => 55,
                'time_limit' => 550,
            ],
            [
                'title' => 'Fase 5: Process',
                'slug' => 'fase-5-process',
                'description' => 'Pemrosesan dan validasi data',
                'story_intro' => 'Data mentah perlu diolah menjadi informasi.',
                'difficulty' => 'medium',
                'order' => 5,
                'max_score' => 200,
                'max_xp' => 60,
                'time_limit' => 600,
            ],
            [
                'title' => 'Fase 6: Analyse',
                'slug' => 'fase-6-analyse',
                'description' => 'Analisis data untuk menghasilkan insight',
                'story_intro' => 'Analisis mengubah data menjadi pengetahuan.',
                'difficulty' => 'hard',
                'order' => 6,
                'max_score' => 220,
                'max_xp' => 65,
                'time_limit' => 650,
            ],
            [
                'title' => 'Fase 7: Disseminate',
                'slug' => 'fase-7-disseminate',
                'description' => 'Diseminasi hasil kepada pengguna',
                'story_intro' => 'Data yang tidak disebarkan adalah data yang mubazir.',
                'difficulty' => 'hard',
                'order' => 7,
                'max_score' => 250,
                'max_xp' => 70,
                'time_limit' => 700,
            ],
            [
                'title' => 'Fase 8: Evaluate',
                'slug' => 'fase-8-evaluate',
                'description' => 'Evaluasi seluruh proses untuk perbaikan',
                'story_intro' => 'Evaluasi adalah kunci perbaikan berkelanjutan!',
                'difficulty' => 'hard',
                'order' => 8,
                'max_score' => 300,
                'max_xp' => 80,
                'time_limit' => 800,
            ],
        ];

        foreach ($levels as $level) {
            Level::create(array_merge($level, ['world_id' => $worldId]));
        }
    }

    private function createStatLandLevels(int $worldId): void
    {
        $levels = [
            [
                'title' => 'Pengenalan Statistika',
                'slug' => 'pengenalan-statistika',
                'description' => 'Konsep dasar statistika',
                'story_intro' => 'Selamat datang di StatLand! Mari mulai dari dasar.',
                'difficulty' => 'easy',
                'order' => 1,
                'max_score' => 100,
                'max_xp' => 35,
                'time_limit' => 350,
            ],
            [
                'title' => 'Jenis-jenis Data',
                'slug' => 'jenis-jenis-data',
                'description' => 'Memahami klasifikasi data',
                'story_intro' => 'Data kualitatif vs kuantitatif, apa bedanya?',
                'difficulty' => 'easy',
                'order' => 2,
                'max_score' => 120,
                'max_xp' => 40,
                'time_limit' => 400,
            ],
            [
                'title' => 'Penyajian Data',
                'slug' => 'penyajian-data',
                'description' => 'Cara menyajikan data dengan efektif',
                'story_intro' => 'Tabel, grafik, atau diagram? Pilih yang tepat!',
                'difficulty' => 'easy',
                'order' => 3,
                'max_score' => 150,
                'max_xp' => 45,
                'time_limit' => 450,
            ],
            [
                'title' => 'Ukuran Pemusatan',
                'slug' => 'ukuran-pemusatan',
                'description' => 'Mean, median, modus',
                'story_intro' => 'Bagaimana meringkas data dengan satu angka?',
                'difficulty' => 'medium',
                'order' => 4,
                'max_score' => 180,
                'max_xp' => 50,
                'time_limit' => 500,
            ],
            [
                'title' => 'Ukuran Penyebaran',
                'slug' => 'ukuran-penyebaran',
                'description' => 'Range, variance, standar deviasi',
                'story_intro' => 'Seberapa tersebar data kita?',
                'difficulty' => 'medium',
                'order' => 5,
                'max_score' => 200,
                'max_xp' => 55,
                'time_limit' => 550,
            ],
            [
                'title' => 'Probabilitas Dasar',
                'slug' => 'probabilitas-dasar',
                'description' => 'Konsep peluang dan probabilitas',
                'story_intro' => 'Berapa peluang kejadian tertentu terjadi?',
                'difficulty' => 'medium',
                'order' => 6,
                'max_score' => 220,
                'max_xp' => 60,
                'time_limit' => 600,
            ],
            [
                'title' => 'Distribusi Normal',
                'slug' => 'distribusi-normal',
                'description' => 'Memahami kurva normal',
                'story_intro' => 'Kurva lonceng yang terkenal!',
                'difficulty' => 'hard',
                'order' => 7,
                'max_score' => 250,
                'max_xp' => 65,
                'time_limit' => 650,
            ],
            [
                'title' => 'Sampling dan Estimasi',
                'slug' => 'sampling-dan-estimasi',
                'description' => 'Teknik pengambilan sampel',
                'story_intro' => 'Bagaimana memilih sampel yang representatif?',
                'difficulty' => 'hard',
                'order' => 8,
                'max_score' => 280,
                'max_xp' => 70,
                'time_limit' => 700,
            ],
            [
                'title' => 'Hipotesis Testing',
                'slug' => 'hipotesis-testing',
                'description' => 'Uji hipotesis statistik',
                'story_intro' => 'Bagaimana membuktikan asumsi dengan data?',
                'difficulty' => 'hard',
                'order' => 9,
                'max_score' => 300,
                'max_xp' => 75,
                'time_limit' => 750,
            ],
            [
                'title' => 'Regresi dan Korelasi',
                'slug' => 'regresi-dan-korelasi',
                'description' => 'Hubungan antar variabel',
                'story_intro' => 'Temukan pola tersembunyi dalam data!',
                'difficulty' => 'hard',
                'order' => 10,
                'max_score' => 350,
                'max_xp' => 80,
                'time_limit' => 800,
            ],
        ];

        foreach ($levels as $level) {
            Level::create(array_merge($level, ['world_id' => $worldId]));
        }
    }
}
