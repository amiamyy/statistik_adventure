@extends('layouts.app')

@section('title', 'Leaderboard - Statistik Adventure')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-5xl font-bold text-gray-800 mb-4">🏆 Leaderboard</h1>
        <p class="text-xl text-gray-600">Pemain Terbaik Statistik Adventure</p>
    </div>

    <!-- Filter -->
    <div class="card mb-8">
        <div class="card-body">
            <div class="flex items-center justify-center gap-4">
                <span class="text-gray-600 font-medium">Filter:</span>
                <div class="flex gap-2">
                    <a href="{{ route('game.leaderboard', ['filter' => 'xp']) }}"
                       class="btn {{ $filter == 'xp' ? 'btn-primary' : 'btn-secondary' }} btn-sm">
                        ⚡ Total XP
                    </a>
                    <a href="{{ route('game.leaderboard', ['filter' => 'score']) }}"
                       class="btn {{ $filter == 'score' ? 'btn-primary' : 'btn-secondary' }} btn-sm">
                        ⭐ Total Score
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">
        <!-- Main Leaderboard -->
        <div class="lg:col-span-2">
            <div class="card">
                <div class="card-body">
                    <h2 class="text-2xl font-bold mb-6">Top 50 Pemain</h2>

                    <div class="space-y-3">
                        @foreach($topPlayers as $player)
                        <div class="leaderboard-item {{ $currentUser->id == $player->id ? 'bg-primary-50 border-2 border-primary-500' : '' }}">
                            <!-- Rank -->
                            <div class="leaderboard-rank {{ $player->rank == 1 ? 'top1' : ($player->rank == 2 ? 'top2' : ($player->rank == 3 ? 'top3' : 'other')) }}">
                                {{ $player->rank }}
                            </div>

                            <!-- Avatar -->
                            <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-xl">
                                {{ strtoupper(substr($player->name, 0, 1)) }}
                            </div>

                            <!-- Info -->
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                    {{ $player->name }}
                                    @if($player->id == $currentUser->id)
                                        <span class="text-xs bg-primary-600 text-white px-2 py-0.5 rounded-full">You</span>
                                    @endif
                                </h3>
                                <p class="text-sm text-gray-600">{{ $player->title }}</p>
                            </div>

                            <!-- Stats -->
                            <div class="text-right">
                                @if($filter == 'score')
                                    <p class="text-2xl font-bold text-yellow-600">{{ number_format($player->total_score) }}</p>
                                    <p class="text-xs text-gray-600">Score</p>
                                @else
                                    <p class="text-2xl font-bold text-primary-600">{{ number_format($player->total_xp) }}</p>
                                    <p class="text-xs text-gray-600">XP</p>
                                @endif
                            </div>

                            <!-- Trophy -->
                            @if($player->rank <= 3)
                            <div class="text-4xl">
                                @if($player->rank == 1) 🥇
                                @elseif($player->rank == 2) 🥈
                                @else 🥉
                                @endif
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    @if($topPlayers->isEmpty())
                    <div class="text-center py-12 text-gray-500">
                        <p class="text-5xl mb-4">🏆</p>
                        <p>Belum ada pemain di leaderboard</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Your Rank -->
            <div class="card bg-gradient-to-br from-primary-500 to-primary-700 text-white">
                <div class="card-body">
                    <h3 class="text-xl font-bold mb-4">Peringkat Anda</h3>
                    <div class="text-center mb-4">
                        <div class="text-6xl font-bold mb-2">#{{ $currentUserRank }}</div>
                        <p class="text-white/80">dari {{ $topPlayers->count() }} pemain</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mt-6 pt-6 border-t border-white/20">
                        <div class="text-center">
                            <p class="text-3xl font-bold">{{ number_format($currentUser->total_xp) }}</p>
                            <p class="text-sm text-white/80">XP</p>
                        </div>
                        <div class="text-center">
                            <p class="text-3xl font-bold">{{ number_format($currentUser->total_score) }}</p>
                            <p class="text-sm text-white/80">Score</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card">
                <div class="card-body">
                    <h3 class="font-bold text-gray-800 mb-4">Statistik Anda</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Level Selesai</span>
                            <span class="font-bold text-green-600">{{ $currentUser->progresses()->where('completed', true)->count() }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Badge</span>
                            <span class="font-bold text-purple-600">{{ $currentUser->badges()->count() }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Gelar</span>
                            <span class="font-bold text-primary-600">{{ $currentUser->getTitle() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="card bg-gradient-to-br from-green-500 to-emerald-600 text-white">
                <div class="card-body text-center">
                    <div class="text-5xl mb-4">🎮</div>
                    <h3 class="text-xl font-bold mb-2">Tingkatkan Peringkat!</h3>
                    <p class="text-white/90 mb-4 text-sm">Main lebih banyak untuk naik peringkat</p>
                    <a href="{{ route('game.worlds.index') }}" class="btn bg-white text-green-600 hover:bg-gray-100 w-full">
                        Mulai Bermain
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
