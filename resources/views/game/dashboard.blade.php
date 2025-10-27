@extends('layouts.app')

@section('title', 'Dashboard - Statistik Adventure')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">
            Selamat Datang, {{ $user->name }}! 👋
        </h1>
        <p class="text-xl text-gray-600">{{ $user->getTitle() }}</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid md:grid-cols-4 gap-6 mb-8">
        <div class="card">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Total XP</p>
                        <p class="text-3xl font-bold text-primary-600">{{ $progressSummary['total_xp'] }}</p>
                    </div>
                    <div class="text-4xl">⚡</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Total Score</p>
                        <p class="text-3xl font-bold text-yellow-600">{{ $progressSummary['total_score'] }}</p>
                    </div>
                    <div class="text-4xl">⭐</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Level Selesai</p>
                        <p class="text-3xl font-bold text-green-600">{{ $progressSummary['completed_levels'] }}/{{ $progressSummary['total_levels'] }}</p>
                    </div>
                    <div class="text-4xl">✅</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Badges</p>
                        <p class="text-3xl font-bold text-purple-600">{{ $progressSummary['badges_count'] }}</p>
                    </div>
                    <div class="text-4xl">🏆</div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Progress Overview -->
            <div class="card">
                <div class="card-body">
                    <h2 class="text-2xl font-bold mb-4">Progress Keseluruhan</h2>
                    <div class="mb-2 flex justify-between text-sm">
                        <span class="text-gray-600">{{ $progressSummary['completed_levels'] }} dari {{ $progressSummary['total_levels'] }} level selesai</span>
                        <span class="font-semibold text-primary-600">{{ $progressSummary['completion_percentage'] }}%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $progressSummary['completion_percentage'] }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Recent Progress -->
            <div class="card">
                <div class="card-body">
                    <h2 class="text-2xl font-bold mb-6">Aktivitas Terakhir</h2>

                    @forelse($recentProgress as $progress)
                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg mb-3">
                        <div class="text-3xl">
                            @if($progress->world_id == 1) 🌏
                            @elseif($progress->world_id == 2) ⚙️
                            @else 📊
                            @endif
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-800">{{ $progress->level->title }}</h3>
                            <p class="text-sm text-gray-600">{{ $progress->world->name }}</p>
                        </div>
                        <div class="text-right">
                            <div class="flex gap-1 mb-1">
                                @for($i = 1; $i <= 3; $i++)
                                    <span class="star {{ $i <= $progress->stars ? 'filled' : 'empty' }}">⭐</span>
                                @endfor
                            </div>
                            <p class="text-sm text-gray-600">{{ $progress->score }} poin</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8 text-gray-500">
                        <p class="text-4xl mb-4">🎮</p>
                        <p>Belum ada aktivitas</p>
                        <p class="text-sm">Mulai petualangan Anda sekarang!</p>
                    </div>
                    @endforelse

                    @if($recentProgress->count() > 0)
                    <div class="text-center mt-4">
                        <a href="{{ route('game.worlds.index') }}" class="btn btn-primary">
                            Lanjutkan Bermain 🚀
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Badges -->
            <div class="card">
                <div class="card-body">
                    <h2 class="text-xl font-bold mb-4">Badge Terbaru</h2>

                    @forelse($badges as $badge)
                    <div class="flex items-center gap-3 mb-3 p-3 bg-gradient-to-r from-yellow-50 to-orange-50 rounded-lg">
                        <div class="text-3xl">{{ $badge->icon }}</div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $badge->name }}</p>
                            <p class="text-xs text-gray-600">{{ $badge->description }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-6 text-gray-500">
                        <p class="text-3xl mb-2">🏆</p>
                        <p class="text-sm">Belum ada badge</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-body">
                    <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
                    <div class="space-y-2">
                        <a href="{{ route('game.worlds.index') }}" class="block p-3 bg-primary-50 hover:bg-primary-100 rounded-lg transition">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">🌍</span>
                                <span class="font-semibold text-primary-700">Pilih Dunia</span>
                            </div>
                        </a>
                        <a href="{{ route('game.leaderboard') }}" class="block p-3 bg-yellow-50 hover:bg-yellow-100 rounded-lg transition">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">🏆</span>
                                <span class="font-semibold text-yellow-700">Leaderboard</span>
                            </div>
                        </a>
                        <a href="{{ route('game.profile') }}" class="block p-3 bg-green-50 hover:bg-green-100 rounded-lg transition">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">👤</span>
                                <span class="font-semibold text-green-700">Profil Saya</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
