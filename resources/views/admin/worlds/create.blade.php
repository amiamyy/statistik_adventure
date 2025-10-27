@extends('layouts.admin')

@section('header', 'Tambah World')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.worlds.index') }}" class="text-blue-600 hover:text-blue-800">
        ← Kembali ke Daftar
    </a>
</div>

<div class="card max-w-3xl">
    <div class="card-body">
        <form action="{{ route('admin.worlds.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Nama World</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded px-3 py-2">
                @error('name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
                @error('description')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Icon (emoji)</label>
                    <input type="text" name="icon" value="{{ old('icon', '🌍') }}" class="w-full border rounded px-3 py-2">
                    <p class="text-xs text-gray-500 mt-1">Contoh: 🌍, 📊, 📈</p>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Cover Image (URL)</label>
                    <input type="text" name="cover_image" value="{{ old('cover_image') }}" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Order</label>
                    <input type="number" name="order" value="{{ old('order', 1) }}" required min="1" class="w-full border rounded px-3 py-2">
                    @error('order')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Min XP Required</label>
                    <input type="number" name="min_xp_required" value="{{ old('min_xp_required', 0) }}" required min="0" class="w-full border rounded px-3 py-2">
                    @error('min_xp_required')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" checked class="mr-2">
                    <span class="text-sm">Aktif</span>
                </label>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.worlds.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
