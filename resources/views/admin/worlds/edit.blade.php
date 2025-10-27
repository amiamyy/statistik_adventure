@extends('layouts.admin')

@section('header', 'Edit World')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.worlds.index') }}" class="text-blue-600 hover:text-blue-800">
        ← Kembali ke Daftar
    </a>
</div>

<div class="card max-w-3xl">
    <div class="card-body">
        <form action="{{ route('admin.worlds.update', $world) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Nama World</label>
                <input type="text" name="name" value="{{ $world->name }}" required class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full border rounded px-3 py-2">{{ $world->description }}</textarea>
            </div>

            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Icon (emoji)</label>
                    <input type="text" name="icon" value="{{ $world->icon }}" class="w-full border rounded px-3 py-2">
                    <p class="text-xs text-gray-500 mt-1">Contoh: 🌍, 📊, 📈</p>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Cover Image (URL)</label>
                    <input type="text" name="cover_image" value="{{ $world->cover_image }}" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Order</label>
                    <input type="number" name="order" value="{{ $world->order }}" required min="1" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Min XP Required</label>
                    <input type="number" name="min_xp_required" value="{{ $world->min_xp_required }}" required min="0" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ $world->is_active ? 'checked' : '' }} class="mr-2">
                    <span class="text-sm">Aktif</span>
                </label>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.worlds.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
