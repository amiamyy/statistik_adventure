@extends('layouts.app')

@section('title', $world->name . ' - Statistik Adventure')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Back Button -->
    <a href="{{ route('game.worlds.index') }}" class="inline-flex items-center text-primary-600 hover:text-primary-700 mb-6">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Kembali ke Peta Dunia
    </a>

    <!-- World Header -->
    <div class="card bg-gradient-to-r from-primary-500 to-primary-700 text-white mb-8">
        <div class="card-body">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-6">
                    <div class="text-7xl">{{ $world->icon }}</div>
                    <div>
                        <h1 class="text-4xl font-bold mb-2">{{ $world->name }}</h1>
                        <p class="text-white/90 text-lg">{{ $world->description }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm mb-2">Progress</p>
                    <p class="text-4xl font-bold">{{ $progressPercentage }}%</p>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="mt-6">
                <div class="w-full bg-white/30 rounded-full h-4">
                    <div class="bg-white rounded-full h-4 transition-all duration-500"
                         style="width: {{ $progressPercentage }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Levels Grid -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($levels as $level)
        <div class="level-card {{ $level->is_unlocked ? 'unlocked' : 'locked' }} {{ $level->is_completed ? 'completed' : '' }}"
             onclick="{{ $level->is_unlocked ? "window.location.href='" . route('game.levels.show', $level->slug) . "'" : '' }}">

            <!-- Level Number -->
            <div class="flex items-center justify-between mb-4">
                <span class="badge-item {{ $level->difficulty == 'easy' ? 'badge-easy' : ($level->difficulty == 'medium' ? 'badge-medium' : 'badge-hard') }}">
                    {{ ucfirst($level->difficulty) }}
                </span>
                <span class="text-2xl font-bold text-gray-400">Level {{ $level->order }}</span>
            </div>

            <!-- Title -->
            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $level->title }}</h3>
            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $level->description }}</p>

            @if($level->is_unlocked)
                @if($level->is_completed)
                    <!-- Completed State -->
                    <div class="mb-4">
                        <div class="flex justify-center gap-1 mb-2">
                            @for($i = 1; $i <= 3; $i++)
                                <span class="text-3xl {{ $i <= $level->stars ? 'text-yellow-400' : 'text-gray-300' }}">⭐</span>
                            @endfor
                        </div>
                        <p class="text-center text-green-600 font-semibold">✅ Selesai</p>
                    </div>
                @endif

                <!-- Info -->
                <div class="grid grid-cols-3 gap-2 text-center text-sm mb-4">
                    <div>
                        <p class="text-gray-500">Max XP</p>
                        <p class="font-bold text-primary-600">{{ $level->max_xp }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Max Score</p>
                        <p class="font-bold text-yellow-600">{{ $level->max_score }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Waktu</p>
                        <p class="font-bold text-gray-700">{{ floor($level->time_limit / 60) }}m</p>
                    </div>
                </div>

                <!-- Action Button -->
                <button class="w-full btn {{ $level->is_completed ? 'btn-secondary' : 'btn-primary' }}">
                    {{ $level->is_completed ? '🔄 Main Lagi' : '🚀 Mulai' }}
                </button>
            @else
                <!-- Locked State -->
                <div class="text-center py-4">
                    <div class="text-5xl mb-3">🔒</div>
                    <p class="text-gray-600 font-semibold">Terkunci</p>
                    <p class="text-sm text-gray-500 mt-1">Selesaikan level sebelumnya</p>
                </div>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endsection
