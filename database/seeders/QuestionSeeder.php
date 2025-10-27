<?php

namespace Database\Seeders;

use App\Models\Level;
use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        // Get first level of each world for sample questions
        $dataNationLevel1 = Level::where('slug', 'pengenalan-satu-data-indonesia')->first();
        $processCoreLevel1 = Level::where('slug', 'fase-1-specify-needs')->first();
        $statlandLevel1 = Level::where('slug', 'pengenalan-statistika')->first();

        if ($dataNationLevel1) {
            $this->createDataNationQuestions($dataNationLevel1->id);
        }

        if ($processCoreLevel1) {
            $this->createProcessCoreQuestions($processCoreLevel1->id);
        }

        if ($statlandLevel1) {
            $this->createStatlandQuestions($statlandLevel1->id);
        }
    }

    private function createDataNationQuestions(int $levelId): void
    {
        // Question 1
        $q1 = Question::create([
            'level_id' => $levelId,
            'question_text' => 'Apa tujuan utama dari kebijakan Satu Data Indonesia?',
            'type' => 'multiple_choice',
            'difficulty' => 'easy',
            'score' => 20,
            'xp' => 10,
            'time_limit' => 60,
            'hint_text' => 'Pikirkan tentang pentingnya keseragaman dan akurasi data di Indonesia',
            'hint_cost' => 5,
            'explanation' => 'Satu Data Indonesia bertujuan untuk menciptakan data yang akurat, mutakhir, terpadu, dapat dipertanggungjawabkan, mudah diakses, dan dapat dibagipakaikan antar instansi.',
            'order' => 1,
        ]);

        $q1->answers()->createMany([
            ['option_text' => 'Meningkatkan efisiensi pengumpulan data pemerintah', 'is_correct' => false, 'order' => 1],
            ['option_text' => 'Menghasilkan data yang akurat, mutakhir, terpadu, dan dapat dibagipakaikan', 'is_correct' => true, 'order' => 2],
            ['option_text' => 'Mengurangi biaya operasional instansi pemerintah', 'is_correct' => false, 'order' => 3],
            ['option_text' => 'Meningkatkan jumlah data yang dikumpulkan', 'is_correct' => false, 'order' => 4],
        ]);

        // Question 2
        $q2 = Question::create([
            'level_id' => $levelId,
            'question_text' => 'Siapakah yang berperan sebagai Pembina Data dalam Satu Data Indonesia?',
            'type' => 'multiple_choice',
            'difficulty' => 'easy',
            'score' => 20,
            'xp' => 10,
            'time_limit' => 60,
            'hint_text' => 'Lihat struktur organisasi Satu Data Indonesia',
            'hint_cost' => 5,
            'explanation' => 'Presiden berperan sebagai Pembina Data dalam implementasi Satu Data Indonesia.',
            'order' => 2,
        ]);

        $q2->answers()->createMany([
            ['option_text' => 'Menteri', 'is_correct' => false, 'order' => 1],
            ['option_text' => 'Presiden', 'is_correct' => true, 'order' => 2],
            ['option_text' => 'Kepala BPS', 'is_correct' => false, 'order' => 3],
            ['option_text' => 'Sekretaris Kabinet', 'is_correct' => false, 'order' => 4],
        ]);

        // Question 3
        $q3 = Question::create([
            'level_id' => $levelId,
            'question_text' => 'Apa yang dimaksud dengan "data" dalam konteks Satu Data Indonesia?',
            'type' => 'multiple_choice',
            'difficulty' => 'easy',
            'score' => 20,
            'xp' => 10,
            'time_limit' => 60,
            'hint_text' => 'Data adalah representasi fakta',
            'hint_cost' => 5,
            'explanation' => 'Data adalah keterangan atau fakta mengenai suatu objek yang dinyatakan dengan nilai (angka, deretan karakter, atau simbol).',
            'order' => 3,
        ]);

        $q3->answers()->createMany([
            ['option_text' => 'Informasi yang sudah diolah', 'is_correct' => false, 'order' => 1],
            ['option_text' => 'Keterangan atau fakta mengenai suatu objek', 'is_correct' => true, 'order' => 2],
            ['option_text' => 'Hasil analisis statistik', 'is_correct' => false, 'order' => 3],
            ['option_text' => 'Dokumen tertulis', 'is_correct' => false, 'order' => 4],
        ]);

        // Question 4
        $q4 = Question::create([
            'level_id' => $levelId,
            'question_text' => 'Manakah yang BUKAN termasuk prinsip Satu Data Indonesia?',
            'type' => 'multiple_choice',
            'difficulty' => 'medium',
            'score' => 20,
            'xp' => 10,
            'time_limit' => 60,
            'hint_text' => 'Ada 6 prinsip utama Satu Data',
            'hint_cost' => 5,
            'explanation' => 'Prinsip Satu Data adalah: (1) Satu standar data, (2) Satu metadata, (3) Satu portal data, (4) Satu geoportal, (5) Satu pusat rujukan waktu, (6) Satu lembaga pengelola.',
            'order' => 4,
        ]);

        $q4->answers()->createMany([
            ['option_text' => 'Satu standar data', 'is_correct' => false, 'order' => 1],
            ['option_text' => 'Satu metadata', 'is_correct' => false, 'order' => 2],
            ['option_text' => 'Satu server penyimpanan', 'is_correct' => true, 'order' => 3],
            ['option_text' => 'Satu portal data', 'is_correct' => false, 'order' => 4],
        ]);

        // Question 5
        $q5 = Question::create([
            'level_id' => $levelId,
            'question_text' => 'Pernyataan berikut yang BENAR tentang interoperabilitas data adalah...',
            'type' => 'multiple_choice',
            'difficulty' => 'medium',
            'score' => 20,
            'xp' => 10,
            'time_limit' => 60,
            'hint_text' => 'Interoperabilitas = kemampuan berbagi dan menggunakan data',
            'hint_cost' => 5,
            'explanation' => 'Interoperabilitas adalah kemampuan data untuk dapat dibagipakaikan dan digunakan antar sistem informasi yang berbeda.',
            'order' => 5,
        ]);

        $q5->answers()->createMany([
            ['option_text' => 'Data hanya bisa digunakan oleh satu instansi', 'is_correct' => false, 'order' => 1],
            ['option_text' => 'Data dapat dibagipakaikan antar sistem yang berbeda', 'is_correct' => true, 'order' => 2],
            ['option_text' => 'Data harus disimpan di satu tempat', 'is_correct' => false, 'order' => 3],
            ['option_text' => 'Data tidak boleh diubah', 'is_correct' => false, 'order' => 4],
        ]);
    }

    private function createProcessCoreQuestions(int $levelId): void
    {
        // Question 1
        $q1 = Question::create([
            'level_id' => $levelId,
            'question_text' => 'Apa kepanjangan dari GSBPM?',
            'type' => 'multiple_choice',
            'difficulty' => 'easy',
            'score' => 20,
            'xp' => 10,
            'time_limit' => 60,
            'hint_text' => 'GSBPM adalah model proses bisnis untuk statistik',
            'hint_cost' => 5,
            'explanation' => 'GSBPM adalah Generic Statistical Business Process Model - model standar internasional untuk proses bisnis statistik.',
            'order' => 1,
        ]);

        $q1->answers()->createMany([
            ['option_text' => 'General Statistical Business Process Model', 'is_correct' => false, 'order' => 1],
            ['option_text' => 'Generic Statistical Business Process Model', 'is_correct' => true, 'order' => 2],
            ['option_text' => 'Global Statistical Business Process Management', 'is_correct' => false, 'order' => 3],
            ['option_text' => 'Generic System Business Process Model', 'is_correct' => false, 'order' => 4],
        ]);

        // Question 2
        $q2 = Question::create([
            'level_id' => $levelId,
            'question_text' => 'Berapa jumlah fase utama dalam GSBPM?',
            'type' => 'multiple_choice',
            'difficulty' => 'easy',
            'score' => 20,
            'xp' => 10,
            'time_limit' => 60,
            'hint_text' => 'Jumlahnya kurang dari 10',
            'hint_cost' => 5,
            'explanation' => 'GSBPM memiliki 8 fase utama ditambah 2 fase overarching (Specify Needs, Design, Build, Collect, Process, Analyse, Disseminate, Evaluate).',
            'order' => 2,
        ]);

        $q2->answers()->createMany([
            ['option_text' => '6 fase', 'is_correct' => false, 'order' => 1],
            ['option_text' => '7 fase', 'is_correct' => false, 'order' => 2],
            ['option_text' => '8 fase', 'is_correct' => true, 'order' => 3],
            ['option_text' => '10 fase', 'is_correct' => false, 'order' => 4],
        ]);

        // Question 3
        $q3 = Question::create([
            'level_id' => $levelId,
            'question_text' => 'Apa aktivitas utama pada fase "Specify Needs"?',
            'type' => 'multiple_choice',
            'difficulty' => 'medium',
            'score' => 20,
            'xp' => 10,
            'time_limit' => 60,
            'hint_text' => 'Fase pertama dimulai dengan identifikasi',
            'hint_cost' => 5,
            'explanation' => 'Fase Specify Needs fokus pada identifikasi kebutuhan data dan informasi dari pengguna.',
            'order' => 3,
        ]);

        $q3->answers()->createMany([
            ['option_text' => 'Mengumpulkan data lapangan', 'is_correct' => false, 'order' => 1],
            ['option_text' => 'Mengidentifikasi kebutuhan data pengguna', 'is_correct' => true, 'order' => 2],
            ['option_text' => 'Menganalisis data statistik', 'is_correct' => false, 'order' => 3],
            ['option_text' => 'Menyebarkan hasil survei', 'is_correct' => false, 'order' => 4],
        ]);
    }

    private function createStatlandQuestions(int $levelId): void
    {
        // Question 1
        $q1 = Question::create([
            'level_id' => $levelId,
            'question_text' => 'Apa yang dimaksud dengan statistika?',
            'type' => 'multiple_choice',
            'difficulty' => 'easy',
            'score' => 20,
            'xp' => 10,
            'time_limit' => 60,
            'hint_text' => 'Statistika adalah ilmu yang mempelajari...',
            'hint_cost' => 5,
            'explanation' => 'Statistika adalah ilmu yang mempelajari cara mengumpulkan, mengolah, menyajikan, menganalisis, dan menginterpretasikan data.',
            'order' => 1,
        ]);

        $q1->answers()->createMany([
            ['option_text' => 'Ilmu tentang angka-angka', 'is_correct' => false, 'order' => 1],
            ['option_text' => 'Ilmu tentang pengumpulan dan analisis data', 'is_correct' => true, 'order' => 2],
            ['option_text' => 'Ilmu tentang matematika', 'is_correct' => false, 'order' => 3],
            ['option_text' => 'Ilmu tentang komputer', 'is_correct' => false, 'order' => 4],
        ]);

        // Question 2
        $q2 = Question::create([
            'level_id' => $levelId,
            'question_text' => 'Manakah yang termasuk statistika deskriptif?',
            'type' => 'multiple_choice',
            'difficulty' => 'easy',
            'score' => 20,
            'xp' => 10,
            'time_limit' => 60,
            'hint_text' => 'Deskriptif = menggambarkan',
            'hint_cost' => 5,
            'explanation' => 'Statistika deskriptif adalah metode yang berkaitan dengan pengumpulan dan penyajian data sehingga memberikan informasi yang berguna.',
            'order' => 2,
        ]);

        $q2->answers()->createMany([
            ['option_text' => 'Uji hipotesis', 'is_correct' => false, 'order' => 1],
            ['option_text' => 'Penyajian data dalam tabel dan grafik', 'is_correct' => true, 'order' => 2],
            ['option_text' => 'Prediksi nilai masa depan', 'is_correct' => false, 'order' => 3],
            ['option_text' => 'Estimasi parameter populasi', 'is_correct' => false, 'order' => 4],
        ]);

        // Question 3
        $q3 = Question::create([
            'level_id' => $levelId,
            'question_text' => 'Apa perbedaan populasi dan sampel?',
            'type' => 'multiple_choice',
            'difficulty' => 'medium',
            'score' => 20,
            'xp' => 10,
            'time_limit' => 60,
            'hint_text' => 'Sampel adalah bagian dari...',
            'hint_cost' => 5,
            'explanation' => 'Populasi adalah keseluruhan objek yang diteliti, sedangkan sampel adalah sebagian dari populasi yang diambil untuk mewakili populasi.',
            'order' => 3,
        ]);

        $q3->answers()->createMany([
            ['option_text' => 'Populasi lebih kecil dari sampel', 'is_correct' => false, 'order' => 1],
            ['option_text' => 'Sampel adalah bagian dari populasi', 'is_correct' => true, 'order' => 2],
            ['option_text' => 'Tidak ada perbedaan', 'is_correct' => false, 'order' => 3],
            ['option_text' => 'Populasi hanya untuk data kualitatif', 'is_correct' => false, 'order' => 4],
        ]);
    }
}
