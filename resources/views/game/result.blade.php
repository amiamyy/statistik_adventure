@extends('layouts.app')

@section('title', 'Hasil - ' . $level->title)

@section('content')
<div class="min-h-screen bg-gradient-to-br from-primary-500 to-purple-600 flex items-center justify-center px-4 py-8">
    <div class="max-w-3xl w-full">
        <div class="card animate-bounce-in">
            <div class="card-body p-8 md:p-12">
                <!-- Celebration Icon -->
                <div class="text-center mb-8">
                    @if($stars >= 3)
                        <div class="text-8xl mb-4 animate-float">🎉</div>
                        <h1 class="text-4xl font-bold text-gray-800 mb-2">Sempurna!</h1>
                    @elseif($stars >= 2)
                        <div class="text-8xl mb-4 animate-float">🌟</div>
                        <h1 class="text-4xl font-bold text-gray-800 mb-2">Hebat!</h1>
                    @elseif($stars >= 1)
                        <div class="text-8xl mb-4 animate-float">👍</div>
                        <h1 class="text-4xl font-bold text-gray-800 mb-2">Bagus!</h1>
                    @else
                        <div class="text-8xl mb-4">💪</div>
                        <h1 class="text-4xl font-bold text-gray-800 mb-2">Tetap Semangat!</h1>
                    @endif
                    <p class="text-xl text-gray-600">{{ $level->title }} Selesai</p>
                </div>

                <!-- Stars -->
                <div class="flex justify-center gap-4 mb-8">
                    @for($i = 1; $i <= 3; $i++)
                        <div class="text-6xl {{ $i <= $stars ? 'text-yellow-400 animate-bounce-in' : 'text-gray-300' }}"
                             style="animation-delay: {{ $i * 0.2 }}s">
                            ⭐
                        </div>
                    @endfor
                </div>

                <!-- Stats Grid -->
                <div class="grid md:grid-cols-3 gap-4 mb-8">
                    <div class="text-center p-6 bg-yellow-50 rounded-xl">
                        <p class="text-sm text-gray-600 mb-2">Total Score</p>
                        <p class="text-4xl font-bold text-yellow-600">{{ $totalScore }}</p>
                        <p class="text-xs text-gray-500 mt-1">dari {{ $level->max_score }}</p>
                    </div>
                    <div class="text-center p-6 bg-primary-50 rounded-xl">
                        <p class="text-sm text-gray-600 mb-2">XP Earned</p>
                        <p class="text-4xl font-bold text-primary-600">+{{ $xpEarned }}</p>
                        <p class="text-xs text-gray-500 mt-1">dari {{ $level->max_xp }}</p>
                    </div>
                    <div class="text-center p-6 bg-green-50 rounded-xl">
                        <p class="text-sm text-gray-600 mb-2">Waktu</p>
                        <p class="text-4xl font-bold text-green-600">{{ gmdate('i:s', $timeSpent) }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ floor($level->time_limit / 60) }} menit tersedia</p>
                    </div>
                </div>

                <!-- New Badges -->
                @if($newBadges->count() > 0)
                <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border-2 border-yellow-300 rounded-xl p-6 mb-8">
                    <h3 class="text-xl font-bold text-center mb-4 text-yellow-900">🏆 Badge Baru!</h3>
                    <div class="grid md:grid-cols-{{ min($newBadges->count(), 3) }} gap-4">
                        @foreach($newBadges as $badge)
                        <div class="text-center p-4 bg-white rounded-lg shadow-sm">
                            <div class="text-4xl mb-2">{{ $badge->icon }}</div>
                            <p class="font-bold text-gray-800">{{ $badge->name }}</p>
                            <p class="text-xs text-gray-600 mt-1">{{ $badge->description }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Answer Summary -->
                <div class="bg-gray-50 rounded-xl p-6 mb-8">
                    <h3 class="font-bold text-gray-800 mb-4">Ringkasan Jawaban</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center text-2xl">✅</div>
                            <div>
                                <p class="text-sm text-gray-600">Benar</p>
                                <p class="text-xl font-bold text-green-600">{{ collect($answers)->where('is_correct', true)->count() }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center text-2xl">❌</div>
                            <div>
                                <p class="text-sm text-gray-600">Salah</p>
                                <p class="text-xl font-bold text-red-600">{{ collect($answers)->where('is_correct', false)->count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="grid md:grid-cols-2 gap-4">
                    <a href="{{ route('game.levels.show', $level->slug) }}" class="btn btn-secondary btn-lg">
                        🔄 Main Lagi
                    </a>
                    <a href="{{ route('game.worlds.show', $level->world->slug) }}" class="btn btn-primary btn-lg">
                        Lanjut Level Berikutnya →
                    </a>
                </div>

                <!-- Share -->
                <div class="mt-8 text-center">
                    <p class="text-sm text-gray-600 mb-3">Bagikan pencapaian Anda!</p>
                    <div class="flex justify-center gap-3">
                        <button class="btn btn-sm bg-blue-600 text-white hover:bg-blue-700">
                            📘 Facebook
                        </button>
                        <button class="btn btn-sm bg-sky-400 text-white hover:bg-sky-500">
                            🐦 Twitter
                        </button>
                        <button class="btn btn-sm bg-green-600 text-white hover:bg-green-700">
                            💬 WhatsApp
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    @if($stars >= 3)
        window.showConfetti();
    @endif
</script>
@endpush
@endsection
