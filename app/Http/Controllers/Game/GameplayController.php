<?php

namespace App\Http\Controllers\Game;

use App\Http\Controllers\Controller;
use App\Models\Level;
use App\Models\Question;
use App\Services\GameService;
use Illuminate\Http\Request;

class GameplayController extends Controller
{
    public function __construct(
        private GameService $gameService
    ) {}

    public function start(Level $level)
    {
        $user = auth()->user();

        // Check if level has questions
        $questionsCount = $level->questions()->where('is_active', true)->count();

        if ($questionsCount === 0) {
            return redirect()->route('game.worlds.show', $level->world->slug)
                ->with('error', 'Level ini belum memiliki pertanyaan. Silakan pilih level lain atau hubungi admin.');
        }

        // Start game session
        $gameData = $this->gameService->startLevel($user, $level);

        return view('game.gameplay', [
            'level' => $level,
            'questions' => $gameData['questions'],
            'totalQuestions' => $gameData['total_questions'],
            'user' => $user,
        ]);
    }

    public function submit(Request $request, Level $level)
    {
        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'answer_id' => 'required|exists:answers,id',
            'time_taken' => 'required|integer|min:0',
        ]);

        $user = auth()->user();
        $question = Question::findOrFail($request->question_id);

        $result = $this->gameService->submitAnswer(
            $user,
            $question,
            $request->answer_id,
            $request->time_taken
        );

        return response()->json($result);
    }

    public function useHint(Request $request, Level $level)
    {
        $request->validate([
            'question_id' => 'required|exists:questions,id',
        ]);

        $user = auth()->user();
        $question = Question::findOrFail($request->question_id);

        $result = $this->gameService->useHint($user, $question);

        return response()->json($result);
    }

    public function result(Level $level)
    {
        $user = auth()->user();

        try {
            $results = $this->gameService->completeLevel($user, $level);

            return view('game.result', [
                'level' => $level,
                'progress' => $results['progress'],
                'totalScore' => $results['total_score'],
                'stars' => $results['stars'],
                'xpEarned' => $results['xp_earned'],
                'timeSpent' => $results['time_spent'],
                'newBadges' => $results['new_badges'],
                'answers' => $results['answers'],
                'user' => $user,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('game.worlds.show', $level->world->slug)
                ->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }
}
