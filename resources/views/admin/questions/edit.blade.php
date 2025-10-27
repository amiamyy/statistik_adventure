@extends('layouts.admin')

@section('header', 'Edit Pertanyaan')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.questions.index') }}" class="text-blue-600 hover:text-blue-800">
        ← Kembali ke Daftar
    </a>
</div>

<div class="card max-w-4xl">
    <div class="card-body">
        <form action="{{ route('admin.questions.update', $question) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Level</label>
                <select name="level_id" required class="w-full border rounded px-3 py-2">
                    @foreach($levels as $level)
                        <option value="{{ $level->id }}" {{ $question->level_id == $level->id ? 'selected' : '' }}>
                            {{ $level->world->name }} - {{ $level->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Teks Pertanyaan</label>
                <textarea name="question_text" required rows="3" class="w-full border rounded px-3 py-2">{{ $question->question_text }}</textarea>
            </div>

            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Tipe</label>
                    <select name="type" required class="w-full border rounded px-3 py-2">
                        <option value="multiple_choice" {{ $question->type == 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                        <option value="true_false" {{ $question->type == 'true_false' ? 'selected' : '' }}>True/False</option>
                        <option value="drag_drop" {{ $question->type == 'drag_drop' ? 'selected' : '' }}>Drag & Drop</option>
                        <option value="matching" {{ $question->type == 'matching' ? 'selected' : '' }}>Matching</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Kesulitan</label>
                    <select name="difficulty" required class="w-full border rounded px-3 py-2">
                        <option value="easy" {{ $question->difficulty == 'easy' ? 'selected' : '' }}>Easy</option>
                        <option value="medium" {{ $question->difficulty == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="hard" {{ $question->difficulty == 'hard' ? 'selected' : '' }}>Hard</option>
                    </select>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Score</label>
                    <input type="number" name="score" value="{{ $question->score }}" required min="1" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">XP</label>
                    <input type="number" name="xp" value="{{ $question->xp }}" required min="1" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Time Limit (detik)</label>
                    <input type="number" name="time_limit" value="{{ $question->time_limit }}" required min="10" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Order</label>
                    <input type="number" name="order" value="{{ $question->order }}" required min="1" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Hint Cost</label>
                    <input type="number" name="hint_cost" value="{{ $question->hint_cost }}" required min="0" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Hint Text</label>
                <textarea name="hint_text" rows="2" class="w-full border rounded px-3 py-2">{{ $question->hint_text }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Explanation</label>
                <textarea name="explanation" rows="2" class="w-full border rounded px-3 py-2">{{ $question->explanation }}</textarea>
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ $question->is_active ? 'checked' : '' }} class="mr-2">
                    <span class="text-sm">Aktif</span>
                </label>
            </div>

            <div class="mb-6">
                <div class="flex justify-between items-center mb-3">
                    <label class="block text-sm font-medium">Jawaban</label>
                    <button type="button" onclick="addAnswer()" class="btn btn-sm btn-secondary">+ Tambah Jawaban</button>
                </div>
                <div id="answersContainer">
                    @foreach($question->answers as $index => $answer)
                    <div class="answer-item mb-3 p-3 border rounded">
                        <div class="flex gap-3">
                            <input type="text" name="answers[{{ $index }}][option_text]" value="{{ $answer->option_text }}" required placeholder="Teks jawaban" class="flex-1 border rounded px-3 py-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="answers[{{ $index }}][is_correct]" value="1" {{ $answer->is_correct ? 'checked' : '' }} class="mr-2">
                                <span class="text-sm">Benar</span>
                            </label>
                            @if($index > 1)
                            <button type="button" onclick="this.closest('.answer-item').remove()" class="text-red-600">Hapus</button>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.questions.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
let answerCount = {{ count($question->answers) }};
function addAnswer() {
    const container = document.getElementById('answersContainer');
    const div = document.createElement('div');
    div.className = 'answer-item mb-3 p-3 border rounded';
    div.innerHTML = `
        <div class="flex gap-3">
            <input type="text" name="answers[${answerCount}][option_text]" required placeholder="Teks jawaban" class="flex-1 border rounded px-3 py-2">
            <label class="flex items-center">
                <input type="checkbox" name="answers[${answerCount}][is_correct]" value="1" class="mr-2">
                <span class="text-sm">Benar</span>
            </label>
            <button type="button" onclick="this.closest('.answer-item').remove()" class="text-red-600">Hapus</button>
        </div>
    `;
    container.appendChild(div);
    answerCount++;
}
</script>
@endsection
