<?php $__env->startSection('title', 'Gameplay - ' . $level->title); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-100 py-8" x-data="questionGame(<?php echo \Illuminate\Support\Js::from($questions)->toHtml() ?>, '<?php echo e($level->slug); ?>')" @alpine:init="startTimer()">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Header Stats -->
        <div class="card mb-6">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800"><?php echo e($level->title); ?></h2>
                        <p class="text-sm text-gray-600">Level <?php echo e($level->order); ?></p>
                    </div>
                    <div class="flex items-center gap-6">
                        <!-- Timer -->
                        <div class="timer" :class="{ 'warning': isWarning }">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span x-text="formattedTime">--:--</span>
                        </div>

                        <!-- Score -->
                        <div class="flex items-center gap-2 bg-yellow-50 px-4 py-2 rounded-lg">
                            <span class="text-2xl">⭐</span>
                            <span class="font-bold text-yellow-600" x-text="score">0</span>
                        </div>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="mt-4">
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-gray-600">Progress</span>
                        <span class="font-semibold" x-text="`${currentQuestionIndex + 1}/${questions.length}`"></span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" :style="`width: ${progress}%`"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Question Card -->
        <div class="question-card" x-show="currentQuestion">
            <!-- Question Number -->
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-bold text-gray-800">
                    Pertanyaan <span x-text="currentQuestionIndex + 1"></span>
                </h3>
                <span class="badge-item badge-medium" x-text="currentQuestion.difficulty"></span>
            </div>

            <!-- Question Text -->
            <div class="mb-8">
                <p class="text-xl text-gray-800 leading-relaxed" x-text="currentQuestion.question_text"></p>
            </div>

            <!-- Hint Section -->
            <div x-show="hintText" class="mb-6 p-4 bg-blue-50 border-l-4 border-blue-500 rounded">
                <div class="flex items-start gap-3">
                    <span class="text-2xl">💡</span>
                    <div>
                        <p class="font-semibold text-blue-900 mb-1">Hint:</p>
                        <p class="text-blue-800" x-text="hintText"></p>
                    </div>
                </div>
            </div>

            <!-- Answers -->
            <div class="space-y-3 mb-6">
                <template x-for="(answer, index) in currentQuestion.answers" :key="answer.id">
                    <div class="answer-option"
                         :class="{
                             'selected': selectedAnswer === answer.id && !showResult,
                             'correct': showResult && answer.is_correct,
                             'incorrect': showResult && selectedAnswer === answer.id && !answer.is_correct
                         }"
                         @click="selectAnswer(answer.id)">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center font-bold"
                                 :class="{
                                     'bg-primary-600 text-white border-primary-600': selectedAnswer === answer.id && !showResult,
                                     'bg-green-600 text-white border-green-600': showResult && answer.is_correct,
                                     'bg-red-600 text-white border-red-600': showResult && selectedAnswer === answer.id && !answer.is_correct,
                                     'border-gray-300': selectedAnswer !== answer.id && !showResult
                                 }">
                                <span x-text="String.fromCharCode(65 + index)"></span>
                            </div>
                            <p class="flex-1 text-gray-800" x-text="answer.option_text"></p>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Explanation (shown after answer) -->
            <div x-show="showResult && explanation" class="mb-6 p-4 rounded-lg"
                 :class="isCorrect ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'">
                <div class="flex items-start gap-3">
                    <span class="text-3xl" x-text="isCorrect ? '✅' : '❌'"></span>
                    <div>
                        <p class="font-semibold mb-2" :class="isCorrect ? 'text-green-900' : 'text-red-900'"
                           x-text="isCorrect ? 'Benar!' : 'Salah!'"></p>
                        <p class="text-gray-700" x-text="explanation"></p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3">
                <button x-show="!showResult && !hintUsed && currentQuestion.hint_text"
                        @click="useHint()"
                        class="btn btn-secondary flex-1">
                    💡 Gunakan Hint (-<span x-text="currentQuestion.hint_cost"></span> XP)
                </button>

                <button x-show="!showResult"
                        @click="submitAnswer()"
                        :disabled="!selectedAnswer || isSubmitting"
                        class="btn btn-primary flex-1"
                        :class="{ 'opacity-50 cursor-not-allowed': !selectedAnswer || isSubmitting }">
                    <span x-show="!isSubmitting">Jawab</span>
                    <span x-show="isSubmitting">Loading...</span>
                </button>

                <button x-show="showResult"
                        @click="nextQuestion()"
                        class="btn btn-primary flex-1">
                    <span x-text="isLastQuestion ? 'Lihat Hasil' : 'Lanjut'"></span>
                    →
                </button>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    // Wait for Alpine to be ready and start the game
    document.addEventListener('alpine:init', () => {
        // Get the Alpine component and start the timer
        const gameElement = document.querySelector('[x-data*="questionGame"]');
        if (gameElement && gameElement.__x) {
            gameElement.__x.$data.startTimer();
        }
    });

    // Fallback: Start timer on DOMContentLoaded if Alpine init hasn't fired yet
    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => {
            const gameElement = document.querySelector('[x-data*="questionGame"]');
            if (gameElement && gameElement.__x && !gameElement.__x.$data.isGameActive) {
                gameElement.__x.$data.startTimer();
            }
        }, 100);
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\MAGANG\statistik_adventure\statistik_adventure-main\resources\views/game/gameplay.blade.php ENDPATH**/ ?>