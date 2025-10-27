@extends('layouts.admin')

@section('header', 'Edit Level')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.levels.index') }}" class="text-blue-600 hover:text-blue-800">
        ← Kembali ke Daftar
    </a>
</div>

<div class="card max-w-3xl">
    <div class="card-body">
        <form action="{{ route('admin.levels.update', $level) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">World</label>
                <select name="world_id" required class="w-full border rounded px-3 py-2">
                    @foreach($worlds as $world)
                        <option value="{{ $world->id }}" {{ $level->world_id == $world->id ? 'selected' : '' }}>
                            {{ $world->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Judul Level</label>
                <input type="text" name="title" value="{{ $level->title }}" required class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full border rounded px-3 py-2">{{ $level->description }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Story Intro</label>
                <textarea name="story_intro" rows="3" class="w-full border rounded px-3 py-2">{{ $level->story_intro }}</textarea>
            </div>

            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Kesulitan</label>
                    <select name="difficulty" required class="w-full border rounded px-3 py-2">
                        <option value="easy" {{ $level->difficulty == 'easy' ? 'selected' : '' }}>Easy</option>
                        <option value="medium" {{ $level->difficulty == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="hard" {{ $level->difficulty == 'hard' ? 'selected' : '' }}>Hard</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Order</label>
                    <input type="number" name="order" value="{{ $level->order }}" required min="1" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Max Score</label>
                    <input type="number" name="max_score" value="{{ $level->max_score }}" required min="0" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Max XP</label>
                    <input type="number" name="max_xp" value="{{ $level->max_xp }}" required min="0" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Time Limit (detik)</label>
                    <input type="number" name="time_limit" value="{{ $level->time_limit }}" required min="30" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Unlock After Level (Optional)</label>
                <select name="unlock_after_level_id" class="w-full border rounded px-3 py-2">
                    <option value="">None</option>
                    @foreach($levels as $lvl)
                        <option value="{{ $lvl->id }}" {{ $level->unlock_after_level_id == $lvl->id ? 'selected' : '' }}>
                            {{ $lvl->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ $level->is_active ? 'checked' : '' }} class="mr-2">
                    <span class="text-sm">Aktif</span>
                </label>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.levels.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
