@extends('layouts.app')

@section('title', $level->title . ' - Statistik Adventure')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-primary-500 to-purple-600 flex items-center justify-center px-4">
    <div class="max-w-3xl w-full">
        <div class="card animate-slide-up">
            <div class="card-body p-8 md:p-12">
                <!-- Back Button -->
                <a href="{{ route('game.worlds.show', $level->world->slug) }}" class="inline-flex items-center text-primary-600 hover:text-primary-700 mb-6">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Kembali
                </a>

                <!-- Level Info -->
                <div class="text-center mb-8">
                    <div class="inline-block mb-4">
                        <span class="badge-item {{ $level->difficulty == 'easy' ? 'badge-easy' : ($level->difficulty == 'medium' ? 'badge-medium' : 'badge-hard') }}">
                            Level {{ $level->order }} - {{ ucfirst($level->difficulty) }}
                        </span>
                    </div>
                    <h1 class="text-4xl font-bold text-gray-800 mb-4">{{ $level->title }}</h1>
                    <p class="text-xl text-gray-600">{{ $level->world->name }}</p>
                </div>

                <!-- Story Intro -->
                @if($level->story_intro)
                <div class="bg-primary-50 border-l-4 border-primary-500 p-6 mb-8 rounded-lg">
                    <p class="text-gray-700 text-lg leading-relaxed">{{ $level->story_intro }}</p>
                </div>
                @endif

                <!-- Level Stats -->
                <div class="grid md:grid-cols-4 gap-4 mb-8">
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <p class="text-3xl mb-2">❓</p>
                        <p class="text-sm text-gray-600">Pertanyaan</p>
                        <p class="font-bold text-xl">{{ $level->questions->count() }}</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <p class="text-3xl mb-2">⏱️</p>
                        <p class="text-sm text-gray-600">Waktu</p>
                        <p class="font-bold text-xl">{{ floor($level->time_limit / 60) }} menit</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <p class="text-3xl mb-2">⚡</p>
                        <p class="text-sm text-gray-600">Max XP</p>
                        <p class="font-bold text-xl">{{ $level->max_xp }}</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <p class="text-3xl mb-2">⭐</p>
                        <p class="text-sm text-gray-600">Max Score</p>
                        <p class="font-bold text-xl">{{ $level->max_score }}</p>
                    </div>
                </div>

                @if($progress && $progress->completed)
                <!-- Previous Best -->
                <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-6">
                    <h3 class="font-bold text-green-800 mb-4 flex items-center gap-2">
                        <span>🏆</span>
                        <span>Pencapaian Terbaik Anda</span>
                    </h3>
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Stars</p>
                            <div class="flex justify-center gap-1">
                                @for($i = 1; $i <= 3; $i++)
                                    <span class="text-2xl {{ $i <= $progress->stars ? 'text-yellow-400' : 'text-gray-300' }}">⭐</span>
                                @endfor
                            </div>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Score</p>
                            <p class="text-2xl font-bold text-yellow-600">{{ $progress->score }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">XP Earned</p>
                            <p class="text-2xl font-bold text-primary-600">{{ $progress->xp_earned }}</p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Tips -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-8">
                    <h3 class="font-bold text-yellow-800 mb-3 flex items-center gap-2">
                        <span>💡</span>
                        <span>Tips</span>
                    </h3>
                    <ul class="space-y-2 text-sm text-gray-700">
                        <li>• Jawab pertanyaan dengan cepat untuk mendapat bonus poin</li>
                        <li>• Gunakan hint jika kesulitan (dengan biaya XP)</li>
                        <li>• Dapatkan 3 bintang dengan skor minimal 90%</li>
                        <li>• Fokus dan baca pertanyaan dengan teliti</li>
                    </ul>
                </div>

                <!-- Start Button -->
                <div class="text-center">
                    <a href="{{ route('game.play.start', $level->slug) }}" class="btn btn-primary btn-lg inline-flex items-center gap-3 px-12 py-4 text-xl">
                        <span>🚀</span>
                        <span>{{ $progress && $progress->completed ? 'Main Lagi' : 'Mulai Sekarang' }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
