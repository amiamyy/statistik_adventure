@extends('layouts.admin')

@section('header', 'Kelola Dunia')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Daftar Dunia</h2>
        <p class="text-gray-600">Kelola dunia game statistik</p>
    </div>
    <a href="{{ route('admin.worlds.create') }}" class="btn btn-primary">
        + Tambah Dunia
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dunia</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Levels</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Min XP</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($worlds as $world)
                    <tr>
                        <td class="px-6 py-4">
                            <span class="font-bold text-gray-600">{{ $world->order }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <span class="text-3xl">{{ $world->icon }}</span>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $world->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $world->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="badge-item bg-blue-100 text-blue-800">{{ $world->levels_count }} levels</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-semibold text-primary-600">{{ $world->min_xp_required }} XP</span>
                        </td>
                        <td class="px-6 py-4">
                            <form action="{{ route('admin.worlds.toggle-active', $world) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="badge-item {{ $world->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $world->is_active ? '✅ Active' : '⏸️ Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.worlds.edit', $world) }}" class="btn btn-sm btn-secondary">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('admin.worlds.destroy', $world) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <div class="text-5xl mb-4">🌍</div>
                            <p>Belum ada dunia</p>
                            <a href="{{ route('admin.worlds.create') }}" class="text-primary-600 hover:text-primary-700 font-semibold">
                                Tambah dunia pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
