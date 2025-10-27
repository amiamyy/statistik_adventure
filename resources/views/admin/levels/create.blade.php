@extends('layouts.admin')

@section('header', 'Tambah Level')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.levels.index') }}" class="text-blue-600 hover:text-blue-800">
        ← Kembali ke Daftar
    </a>
</div>

<div class="card max-w-3xl">
    <div class="card-body">
        <form action="{{ route('admin.levels.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">World</label>
                <select name="world_id" required class="w-full border rounded px-3 py-2">
                    <option value="">Pilih World</option>
                    @foreach($worlds as $world)
                        <option value="{{ $world->id }}">{{ $world->name }}</option>
                    @endforeach
                </select>
                @error('world_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Judul Level</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="w-full border rounded px-3 py-2">
                @error('title')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Story Intro</label>
                <textarea name="story_intro" rows="3" class="w-full border rounded px-3 py-2">{{ old('story_intro') }}</textarea>
            </div>

            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Kesulitan</label>
                    <select name="difficulty" required class="w-full border rounded px-3 py-2">
                        <option value="easy">Easy</option>
                        <option value="medium">Medium</option>
                        <option value="hard">Hard</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Order</label>
                    <input type="number" name="order" value="1" required min="1" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Max Score</label>
                    <input type="number" name="max_score" value="100" required min="0" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Max XP</label>
                    <input type="number" name="max_xp" value="50" required min="0" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Time Limit (detik)</label>
                    <input type="number" name="time_limit" value="300" required min="30" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Unlock After Level (Optional)</label>
                <select name="unlock_after_level_id" class="w-full border rounded px-3 py-2">
                    <option value="">None</option>
                    @foreach($levels as $lvl)
                        <option value="{{ $lvl->id }}">{{ $lvl->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" checked class="mr-2">
                    <span class="text-sm">Aktif</span>
                </label>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.levels.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
