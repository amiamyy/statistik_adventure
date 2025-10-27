@extends('layouts.admin')

@section('header', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid md:grid-cols-4 gap-6 mb-8">
    <div class="card">
        <div class="card-body">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Total Users</p>
                    <p class="text-3xl font-bold text-primary-600">{{ $stats['total_users'] }}</p>
                </div>
                <div class="text-4xl">👥</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Worlds</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $stats['total_worlds'] }}</p>
                </div>
                <div class="text-4xl">🌍</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Levels</p>
                    <p class="text-3xl font-bold text-green-600">{{ $stats['total_levels'] }}</p>
                </div>
                <div class="text-4xl">📚</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Questions</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $stats['total_questions'] }}</p>
                </div>
                <div class="text-4xl">❓</div>
            </div>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-8">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Top Players -->
        <div class="card">
            <div class="card-body">
                <h2 class="text-xl font-bold mb-6">Top 5 Players</h2>
                <div class="space-y-3">
                    @foreach($topPlayers as $index => $player)
                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                            {{ $index + 1 }}
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800">{{ $player->name }}</p>
                            <p class="text-sm text-gray-600">{{ $player->email }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-primary-600">{{ number_format($player->total_xp) }} XP</p>
                            <p class="text-sm text-gray-600">{{ number_format($player->total_score) }} Score</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- World Stats -->
        <div class="card">
            <div class="card-body">
                <h2 class="text-xl font-bold mb-6">World Completion Stats</h2>
                <div class="space-y-4">
                    @foreach($worlds as $world)
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="font-semibold text-gray-800">{{ $world->icon }} {{ $world->name }}</span>
                            <span class="text-sm text-gray-600">
                                {{ $world->completed_count }} / {{ $world->levels_count * $stats['total_users'] }}
                            </span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill"
                                 style="width: {{ $world->levels_count > 0 ? ($world->completed_count / ($world->levels_count * max($stats['total_users'], 1))) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Quick Actions -->
        <div class="card">
            <div class="card-body">
                <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
                <div class="space-y-2">
                    <a href="{{ route('admin.worlds.create') }}" class="block p-3 bg-primary-50 hover:bg-primary-100 rounded-lg transition">
                        <div class="flex items-center gap-3">
                            <span class="text-xl">🌍</span>
                            <span class="font-semibold text-primary-700">Tambah Dunia</span>
                        </div>
                    </a>
                    <a href="{{ route('admin.levels.create') }}" class="block p-3 bg-green-50 hover:bg-green-100 rounded-lg transition">
                        <div class="flex items-center gap-3">
                            <span class="text-xl">📚</span>
                            <span class="font-semibold text-green-700">Tambah Level</span>
                        </div>
                    </a>
                    <a href="{{ route('admin.questions.create') }}" class="block p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition">
                        <div class="flex items-center gap-3">
                            <span class="text-xl">❓</span>
                            <span class="font-semibold text-purple-700">Tambah Pertanyaan</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- System Info -->
        <div class="card">
            <div class="card-body">
                <h2 class="text-xl font-bold mb-4">System Info</h2>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-gray-600">Laravel Version</p>
                        <p class="font-semibold">{{ app()->version() }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">PHP Version</p>
                        <p class="font-semibold">{{ phpversion() }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Total Completions</p>
                        <p class="font-semibold">{{ number_format($stats['total_completions']) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
