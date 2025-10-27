@extends('layouts.admin')

@section('header', 'Detail User')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:text-blue-800">
        ← Kembali ke Daftar
    </a>
</div>

<div class="grid md:grid-cols-3 gap-6 mb-6">
    <div class="card">
        <div class="card-body">
            <h3 class="text-lg font-semibold mb-4">Informasi User</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600">Nama</p>
                    <p class="font-medium">{{ $user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Email</p>
                    <p class="font-medium">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Title</p>
                    <p class="font-medium">{{ $user->getTitle() }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Bergabung</p>
                    <p class="font-medium">{{ $user->created_at->format('d M Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h3 class="text-lg font-semibold mb-4">Statistik</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600">Total XP</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $user->total_xp }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Score</p>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($user->total_score) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Level Completed</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $user->progresses->where('completed', true)->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h3 class="text-lg font-semibold mb-4">Badges</h3>
            <div class="space-y-2">
                @forelse($user->badges as $badge)
                    <div class="flex items-center gap-2 p-2 bg-gray-50 rounded">
                        <span class="text-2xl">{{ $badge->icon }}</span>
                        <div>
                            <p class="text-sm font-medium">{{ $badge->name }}</p>
                            <p class="text-xs text-gray-500">{{ $badge->pivot->earned_at->format('d M Y') }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada badge</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h3 class="text-lg font-semibold mb-4">Progress Level</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">World</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Level</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">XP Earned</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stars</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Completed At</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($user->progresses->sortByDesc('completed_at') as $progress)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $progress->level->world->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $progress->level->title }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $progress->score }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $progress->xp_earned }} XP</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="text-yellow-500">{{ str_repeat('⭐', $progress->stars) }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="px-2 py-1 rounded text-xs {{ $progress->completed ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $progress->completed ? 'Completed' : 'In Progress' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{ $progress->completed_at ? $progress->completed_at->format('d M Y H:i') : '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            Belum ada progress
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
