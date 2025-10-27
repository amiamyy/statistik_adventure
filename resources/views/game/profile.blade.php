@extends('layouts.app')

@section('title', 'Profil - Statistik Adventure')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header Card -->
    <div class="card bg-gradient-to-r from-primary-500 to-purple-600 text-white mb-8">
        <div class="card-body">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <!-- Avatar -->
                <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center text-primary-600 text-5xl font-bold shadow-xl">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <!-- Info -->
                <div class="flex-1 text-center md:text-left">
                    <h1 class="text-4xl font-bold mb-2">{{ $user->name }}</h1>
                    <p class="text-2xl text-white/90 mb-4">{{ $user->getTitle() }}</p>
                    <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                        <div class="bg-white/20 px-4 py-2 rounded-lg backdrop-blur">
                            <p class="text-sm text-white/80">Total XP</p>
                            <p class="text-2xl font-bold">{{ number_format($user->total_xp) }}</p>
                        </div>
                        <div class="bg-white/20 px-4 py-2 rounded-lg backdrop-blur">
                            <p class="text-sm text-white/80">Total Score</p>
                            <p class="text-2xl font-bold">{{ number_format($user->total_score) }}</p>
                        </div>
                        <div class="bg-white/20 px-4 py-2 rounded-lg backdrop-blur">
                            <p class="text-sm text-white/80">Level Selesai</p>
                            <p class="text-2xl font-bold">{{ $progressSummary['completed_levels'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Progress Summary -->
            <div class="card">
                <div class="card-body">
                    <h2 class="text-2xl font-bold mb-6">Ringkasan Progress</h2>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="text-center p-6 bg-primary-50 rounded-xl">
                            <div class="text-5xl mb-3">📊</div>
                            <p class="text-3xl font-bold text-primary-600 mb-1">{{ $progressSummary['completion_percentage'] }}%</p>
                            <p class="text-gray-600">Completion Rate</p>
                        </div>
                        <div class="text-center p-6 bg-yellow-50 rounded-xl">
                            <div class="text-5xl mb-3">⭐</div>
                            <p class="text-3xl font-bold text-yellow-600 mb-1">{{ $progressSummary['total_stars'] }}</p>
                            <p class="text-gray-600">Total Stars</p>
                            <p class="text-sm text-gray-500">dari {{ $progressSummary['max_stars'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card">
                <div class="card-body">
                    <h2 class="text-2xl font-bold mb-6">Riwayat Permainan</h2>
                    <div class="space-y-3">
                        @forelse($allProgress as $progress)
                        <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="text-3xl">
                                @if($progress->completed) ✅ @else ⏳ @endif
                            </div>
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-800">{{ $progress->level->title }}</h3>
                                <p class="text-sm text-gray-600">{{ $progress->world->name }}</p>
                                <p class="text-xs text-gray-500">{{ $progress->completed_at?->diffForHumans() }}</p>
                            </div>
                            <div class="text-right">
                                <div class="flex gap-1 mb-1">
                                    @for($i = 1; $i <= 3; $i++)
                                        <span class="text-xl {{ $i <= $progress->stars ? 'text-yellow-400' : 'text-gray-300' }}">⭐</span>
                                    @endfor
                                </div>
                                <p class="text-sm font-semibold text-gray-700">{{ $progress->score }} pts</p>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8 text-gray-500">
                            <p>Belum ada riwayat permainan</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- All Badges -->
            <div class="card">
                <div class="card-body">
                    <h2 class="text-xl font-bold mb-6">Koleksi Badge 🏆</h2>
                    <div class="grid grid-cols-2 gap-3">
                        @forelse($badges as $badge)
                        <div class="text-center p-4 bg-gradient-to-br from-yellow-50 to-orange-50 rounded-lg border border-yellow-200">
                            <div class="text-4xl mb-2">{{ $badge->icon }}</div>
                            <p class="font-bold text-sm text-gray-800">{{ $badge->name }}</p>
                            <p class="text-xs text-gray-600 mt-1">{{ $badge->pivot->earned_at->format('d M Y') }}</p>
                        </div>
                        @empty
                        <div class="col-span-2 text-center py-6 text-gray-500">
                            <p class="text-3xl mb-2">🏆</p>
                            <p class="text-sm">Belum ada badge</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Account Info -->
            <div class="card">
                <div class="card-body">
                    <h2 class="text-xl font-bold mb-4">Informasi Akun</h2>
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="text-gray-600 mb-1">Email</p>
                            <p class="font-semibold text-gray-800">{{ $user->email }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 mb-1">Member Since</p>
                            <p class="font-semibold text-gray-800">{{ $user->created_at->format('d F Y') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 mb-1">Last Activity</p>
                            <p class="font-semibold text-gray-800">{{ $user->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
