@extends('layouts.admin')

@section('header', 'Tambah Pertanyaan')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.questions.index') }}" class="text-blue-600 hover:text-blue-800">
        ← Kembali ke Daftar
    </a>
</div>

<div class="card max-w-4xl">
    <div class="card-body">
        <form action="{{ route('admin.questions.store') }}" method="POST" id="questionForm">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Level</label>
                <select name="level_id" required class="w-full border rounded px-3 py-2">
                    <option value="">Pilih Level</option>
                    @foreach($levels as $level)
                        <option value="{{ $level->id }}">{{ $level->world->name }} - {{ $level->title }}</option>
                    @endforeach
                </select>
                @error('level_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Teks Pertanyaan</label>
                <textarea name="question_text" required rows="3" class="w-full border rounded px-3 py-2">{{ old('question_text') }}</textarea>
                @error('question_text')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Tipe</label>
                    <select name="type" required class="w-full border rounded px-3 py-2">
                        <option value="multiple_choice">Multiple Choice</option>
                        <option value="true_false">True/False</option>
                        <option value="drag_drop">Drag & Drop</option>
                        <option value="matching">Matching</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Kesulitan</label>
                    <select name="difficulty" required class="w-full border rounded px-3 py-2">
                        <option value="easy">Easy</option>
                        <option value="medium">Medium</option>
                        <option value="hard">Hard</option>
                    </select>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Score</label>
                    <input type="number" name="score" value="10" required min="1" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">XP</label>
                    <input type="number" name="xp" value="5" required min="1" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Time Limit (detik)</label>
                    <input type="number" name="time_limit" value="60" required min="10" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Order</label>
                    <input type="number" name="order" value="1" required min="1" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Hint Cost</label>
                    <input type="number" name="hint_cost" value="5" required min="0" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Hint Text</label>
                <textarea name="hint_text" rows="2" class="w-full border rounded px-3 py-2">{{ old('hint_text') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Explanation</label>
                <textarea name="explanation" rows="2" class="w-full border rounded px-3 py-2">{{ old('explanation') }}</textarea>
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" checked class="mr-2">
                    <span class="text-sm">Aktif</span>
                </label>
            </div>

            <div class="mb-6">
                <div class="flex justify-between items-center mb-3">
                    <label class="block text-sm font-medium">Jawaban</label>
                    <button type="button" onclick="addAnswer()" class="btn btn-sm btn-secondary">+ Tambah Jawaban</button>
                </div>
                <div id="answersContainer">
                    <div class="answer-item mb-3 p-3 border rounded">
                        <div class="flex gap-3">
                            <input type="text" name="answers[0][option_text]" required placeholder="Teks jawaban" class="flex-1 border rounded px-3 py-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="answers[0][is_correct]" value="1" class="mr-2">
                                <span class="text-sm">Benar</span>
                            </label>
                        </div>
                    </div>
                    <div class="answer-item mb-3 p-3 border rounded">
                        <div class="flex gap-3">
                            <input type="text" name="answers[1][option_text]" required placeholder="Teks jawaban" class="flex-1 border rounded px-3 py-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="answers[1][is_correct]" value="1" class="mr-2">
                                <span class="text-sm">Benar</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.questions.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
let answerCount = 2;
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
