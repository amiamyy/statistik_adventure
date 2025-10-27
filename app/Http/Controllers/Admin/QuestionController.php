<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Level;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index()
    {
        $questions = Question::with(['level.world', 'answers'])
            ->withCount('answers')
            ->orderBy('level_id')
            ->orderBy('order')
            ->get();

        return view('admin.questions.index', compact('questions'));
    }

    public function create()
    {
        $levels = Level::with('world')->orderBy('world_id')->orderBy('order')->get();
        return view('admin.questions.create', compact('levels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'level_id' => 'required|exists:levels,id',
            'question_text' => 'required|string',
            'question_image' => 'nullable|string',
            'type' => 'required|in:multiple_choice,true_false,drag_drop,matching',
            'difficulty' => 'required|in:easy,medium,hard',
            'score' => 'required|integer|min:1',
            'xp' => 'required|integer|min:1',
            'time_limit' => 'required|integer|min:10',
            'hint_text' => 'nullable|string',
            'hint_cost' => 'required|integer|min:0',
            'explanation' => 'nullable|string',
            'order' => 'required|integer|min:1',
            'is_active' => 'boolean',
            'answers' => 'required|array|min:2',
            'answers.*.option_text' => 'required|string',
            'answers.*.is_correct' => 'boolean',
        ]);

        $question = Question::create([
            'level_id' => $validated['level_id'],
            'question_text' => $validated['question_text'],
            'question_image' => $validated['question_image'],
            'type' => $validated['type'],
            'difficulty' => $validated['difficulty'],
            'score' => $validated['score'],
            'xp' => $validated['xp'],
            'time_limit' => $validated['time_limit'],
            'hint_text' => $validated['hint_text'],
            'hint_cost' => $validated['hint_cost'],
            'explanation' => $validated['explanation'],
            'order' => $validated['order'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        // Create answers
        foreach ($validated['answers'] as $index => $answerData) {
            $question->answers()->create([
                'option_text' => $answerData['option_text'],
                'is_correct' => $answerData['is_correct'] ?? false,
                'order' => $index + 1,
            ]);
        }

        return redirect()->route('admin.questions.index')
            ->with('success', 'Pertanyaan berhasil ditambahkan!');
    }

    public function edit(Question $question)
    {
        $question->load('answers');
        $levels = Level::with('world')->orderBy('world_id')->orderBy('order')->get();
        return view('admin.questions.edit', compact('question', 'levels'));
    }

    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'level_id' => 'required|exists:levels,id',
            'question_text' => 'required|string',
            'question_image' => 'nullable|string',
            'type' => 'required|in:multiple_choice,true_false,drag_drop,matching',
            'difficulty' => 'required|in:easy,medium,hard',
            'score' => 'required|integer|min:1',
            'xp' => 'required|integer|min:1',
            'time_limit' => 'required|integer|min:10',
            'hint_text' => 'nullable|string',
            'hint_cost' => 'required|integer|min:0',
            'explanation' => 'nullable|string',
            'order' => 'required|integer|min:1',
            'is_active' => 'boolean',
            'answers' => 'required|array|min:2',
            'answers.*.option_text' => 'required|string',
            'answers.*.is_correct' => 'boolean',
        ]);

        $question->update([
            'level_id' => $validated['level_id'],
            'question_text' => $validated['question_text'],
            'question_image' => $validated['question_image'],
            'type' => $validated['type'],
            'difficulty' => $validated['difficulty'],
            'score' => $validated['score'],
            'xp' => $validated['xp'],
            'time_limit' => $validated['time_limit'],
            'hint_text' => $validated['hint_text'],
            'hint_cost' => $validated['hint_cost'],
            'explanation' => $validated['explanation'],
            'order' => $validated['order'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        // Delete old answers and create new ones
        $question->answers()->delete();
        foreach ($validated['answers'] as $index => $answerData) {
            $question->answers()->create([
                'option_text' => $answerData['option_text'],
                'is_correct' => $answerData['is_correct'] ?? false,
                'order' => $index + 1,
            ]);
        }

        return redirect()->route('admin.questions.index')
            ->with('success', 'Pertanyaan berhasil diperbarui!');
    }

    public function destroy(Question $question)
    {
        $question->delete();

        return redirect()->route('admin.questions.index')
            ->with('success', 'Pertanyaan berhasil dihapus!');
    }

    public function toggleActive(Question $question)
    {
        $question->update(['is_active' => !$question->is_active]);

        return back()->with('success', 'Status pertanyaan berhasil diubah!');
    }
}
