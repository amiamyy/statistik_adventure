<?php

namespace App\Services;

use App\Models\Answer;
use App\Models\Level;
use App\Models\Question;
use App\Models\User;
use App\Models\UserQuestionLog;
use Illuminate\Support\Facades\Session;

class GameService
{
    public function __construct(
        private ScoreService $scoreService,
        private ProgressService $progressService
    ) {}

    /**
     * Start a new game session for a level
     */
    public function startLevel(User $user, Level $level): array
    {
        $questions = $level->questions()
            ->with('answers')
            ->where('is_active', true)
            ->get();

        Session::put("game_session_{$level->id}", [
            'level_id' => $level->id,
            'started_at' => now(),
            'current_question' => 0,
            'total_questions' => $questions->count(),
            'score' => 0,
            'answers' => [],
            'hint_used' => false,
        ]);

        return [
            'level' => $level,
            'questions' => $questions,
            'total_questions' => $questions->count(),
        ];
    }

    /**
     * Submit answer for a question
     */
    public function submitAnswer(
        User $user,
        Question $question,
        int $answerId,
        int $timeTaken
    ): array {
        $answer = Answer::find($answerId);
        $isCorrect = $answer && $answer->is_correct;

        $sessionKey = "game_session_{$question->level_id}";
        $session = Session::get($sessionKey);

        // Calculate score for this question
        $scoreEarned = 0;
        if ($isCorrect) {
            $scoreEarned = $this->scoreService->calculateScore(
                $question->score,
                $timeTaken,
                $question->time_limit,
                $session['hint_used'] ?? false
            );
        }

        // Log the answer
        UserQuestionLog::create([
            'user_id' => $user->id,
            'question_id' => $question->id,
            'answer_id' => $answerId,
            'is_correct' => $isCorrect,
            'time_taken' => $timeTaken,
            'score_earned' => $scoreEarned,
            'hint_used' => $session['hint_used'] ?? false,
        ]);

        // Update session
        $session['score'] += $scoreEarned;
        $session['current_question']++;
        $session['answers'][] = [
            'question_id' => $question->id,
            'answer_id' => $answerId,
            'is_correct' => $isCorrect,
            'score' => $scoreEarned,
        ];
        $session['hint_used'] = false; // Reset hint for next question

        Session::put($sessionKey, $session);

        return [
            'is_correct' => $isCorrect,
            'score_earned' => $scoreEarned,
            'correct_answer' => $question->getCorrectAnswer(),
            'explanation' => $question->explanation,
            'is_last_question' => $session['current_question'] >= $session['total_questions'],
        ];
    }

    /**
     * Use hint for current question
     */
    public function useHint(User $user, Question $question): array
    {
        $sessionKey = "game_session_{$question->level_id}";
        $session = Session::get($sessionKey);

        // Check if user has enough XP
        if ($user->total_xp < $question->hint_cost) {
            return [
                'success' => false,
                'message' => 'XP tidak cukup untuk menggunakan hint',
            ];
        }

        // Check if hint already used
        if ($session['hint_used'] ?? false) {
            return [
                'success' => false,
                'message' => 'Hint sudah digunakan untuk pertanyaan ini',
            ];
        }

        // Deduct XP
        $user->decrement('total_xp', $question->hint_cost);

        // Mark hint as used
        $session['hint_used'] = true;
        Session::put($sessionKey, $session);

        return [
            'success' => true,
            'hint' => $question->hint_text,
            'xp_cost' => $question->hint_cost,
        ];
    }

    /**
     * Complete level and get results
     */
    public function completeLevel(User $user, Level $level): array
    {
        $sessionKey = "game_session_{$level->id}";
        $session = Session::get($sessionKey);

        if (!$session) {
            throw new \Exception('Game session not found');
        }

        $totalScore = $session['score'];
        $startedAt = $session['started_at'];
        $timeTaken = now()->diffInSeconds($startedAt);

        // Save progress
        $progress = $this->progressService->completeLevel(
            $user,
            $level,
            $totalScore,
            $timeTaken,
            false // We track hint per question, not per level
        );

        // Clear session
        Session::forget($sessionKey);

        // Get newly earned badges
        $newBadges = $user->badges()
            ->wherePivot('earned_at', '>=', now()->subMinutes(1))
            ->get();

        return [
            'progress' => $progress,
            'total_score' => $totalScore,
            'stars' => $progress->stars,
            'xp_earned' => $progress->xp_earned,
            'time_spent' => $timeTaken,
            'new_badges' => $newBadges,
            'answers' => $session['answers'],
        ];
    }

    /**
     * Get current game session
     */
    public function getCurrentSession(Level $level): ?array
    {
        return Session::get("game_session_{$level->id}");
    }
}
