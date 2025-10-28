<?php $__env->startSection('title', 'Gameplay - ' . $level->title); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50 py-8" x-data="questionGame(<?php echo \Illuminate\Support\Js::from($questions)->toHtml() ?>, '<?php echo e($level->slug); ?>')" x-init="init(); startTimer()">
    <div class="max-w-5xl mx-auto px-4">
        <!-- Header Stats -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-8 border border-gray-100">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-1"><?php echo e($level->title); ?></h2>
                    <p class="text-sm text-gray-600 font-medium">Level <?php echo e($level->order); ?></p>
                </div>
                <div class="flex items-center gap-6">
                    <!-- Timer -->
                    <div class="flex items-center gap-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white px-5 py-3 rounded-xl shadow-md" :class="{ 'from-red-500 to-red-600 animate-pulse': isWarning }">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="font-bold text-lg" x-text="formattedTime">--:--</span>
                    </div>

                    <!-- Score -->
                    <div class="flex items-center gap-3 bg-gradient-to-r from-yellow-400 to-yellow-500 px-5 py-3 rounded-xl shadow-md">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                        <span class="font-bold text-white text-lg" x-text="score">0</span>
                    </div>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="mt-6">
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-700 font-medium">Kemajuan</span>
                    <span class="font-bold text-primary-600" x-text="`Soal ${currentQuestionIndex + 1} dari ${questions.length}`"></span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden shadow-inner">
                    <div class="h-full bg-gradient-to-r from-primary-500 via-primary-600 to-purple-600 transition-all duration-500 ease-out rounded-full" :style="`width: ${progress}%`"></div>
                </div>
            </div>
        </div>

        <!-- Question Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100" x-show="currentQuestion !== null" style="display: none;">
            <div class="p-8">
                <!-- Question Number & Difficulty -->
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
                    <h3 class="text-3xl font-bold text-gray-900">
                        Pertanyaan <span class="text-primary-600" x-text="currentQuestionIndex + 1"></span>
                    </h3>
                    <span class="px-4 py-2 rounded-full text-sm font-bold uppercase tracking-wide" 
                          :class="{
                              'bg-green-100 text-green-700': currentQuestion?.difficulty === 'easy',
                              'bg-yellow-100 text-yellow-700': currentQuestion?.difficulty === 'medium',
                              'bg-red-100 text-red-700': currentQuestion?.difficulty === 'hard'
                          }"
                          x-text="currentQuestion?.difficulty === 'easy' ? 'Mudah' : currentQuestion?.difficulty === 'medium' ? 'Sedang' : 'Sulit'"></span>
                </div>

                <!-- Question Text -->
                <div class="mb-8 bg-gray-50 p-6 rounded-xl border-l-4 border-primary-500">
                    <p class="text-xl text-gray-800 leading-relaxed font-medium" x-text="currentQuestion?.question_text || ''"></p>
                </div>

                <!-- Hint Section -->
                <div x-show="hintText" class="mb-8 p-5 bg-blue-50 border-l-4 border-blue-500 rounded-xl shadow-sm">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-blue-900 mb-2 text-lg">Petunjuk:</p>
                            <p class="text-blue-800" x-text="hintText"></p>
                        </div>
                    </div>
                </div>

                <!-- Answers -->
                <div class="space-y-4 mb-8">
                    <template x-for="(answer, index) in (currentQuestion?.answers || [])" :key="answer.id">
                        <div class="relative p-5 border-2 rounded-xl cursor-pointer transition-all duration-200 transform hover:scale-102"
                             :class="{
                                 'border-gray-300 hover:border-primary-500 hover:shadow-md bg-white': selectedAnswer !== answer.id && !showResult,
                                 'border-primary-600 bg-primary-50 shadow-lg scale-102': selectedAnswer === answer.id && !showResult,
                                 'border-green-500 bg-green-50': showResult && answer.is_correct,
                                 'border-red-500 bg-red-50': showResult && selectedAnswer === answer.id && !answer.is_correct
                             }"
                             @click="selectAnswer(answer.id)">
                            <div class="flex items-center gap-4">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full border-2 flex items-center justify-center font-bold text-lg transition-all"
                                     :class="{
                                         'bg-white border-gray-400 text-gray-600': selectedAnswer !== answer.id && !showResult,
                                         'bg-primary-600 border-primary-600 text-white': selectedAnswer === answer.id && !showResult,
                                         'bg-green-600 border-green-600 text-white': showResult && answer.is_correct,
                                         'bg-red-600 border-red-600 text-white': showResult && selectedAnswer === answer.id && !answer.is_correct
                                     }">
                                    <span x-text="String.fromCharCode(65 + index)"></span>
                                </div>
                                <p class="flex-1 text-gray-800 font-medium text-lg" x-text="answer.option_text"></p>
                                
                                <!-- Checkmark for correct answer -->
                                <div x-show="showResult && answer.is_correct" class="flex-shrink-0">
                                    <svg class="w-7 h-7 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                
                                <!-- X mark for incorrect answer -->
                                <div x-show="showResult && selectedAnswer === answer.id && !answer.is_correct" class="flex-shrink-0">
                                    <svg class="w-7 h-7 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Explanation (shown after answer) -->
                <div x-show="showResult && explanation" class="mb-8 p-6 rounded-xl shadow-md"
                     :class="isCorrect ? 'bg-green-50 border-2 border-green-200' : 'bg-red-50 border-2 border-red-200'">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center"
                             :class="isCorrect ? 'bg-green-500' : 'bg-red-500'">
                            <svg x-show="isCorrect" class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <svg x-show="!isCorrect" class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-xl mb-3" :class="isCorrect ? 'text-green-900' : 'text-red-900'"
                               x-text="isCorrect ? 'Jawaban Benar!' : 'Jawaban Salah!'"></p>
                            <p class="text-gray-700 leading-relaxed" x-text="explanation"></p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4">
                    <button x-show="!showResult && !hintUsed && currentQuestion?.hint_text"
                            @click="useHint()"
                            class="flex-1 bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-4 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center justify-center gap-2">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Gunakan Petunjuk (-<span x-text="currentQuestion?.hint_cost || 0"></span> XP)</span>
                    </button>

                    <button x-show="!showResult"
                            @click="submitAnswer()"
                            x-bind:disabled="!selectedAnswer || isSubmitting"
                            class="flex-1 bg-gradient-to-r from-primary-600 to-purple-600 text-white px-6 py-4 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                            x-bind:class="{ 'opacity-50 cursor-not-allowed': !selectedAnswer || isSubmitting }">
                        <span x-show="!isSubmitting">Kirim Jawaban</span>
                        <span x-show="isSubmitting" class="flex items-center justify-center gap-2">
                            <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Memproses...
                        </span>
                    </button>

                    <button x-show="showResult"
                            @click="nextQuestion()"
                            class="flex-1 bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-4 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center justify-center gap-2">
                        <template x-if="isLastQuestion">
                            <span class="flex items-center gap-2">
                                Lihat Hasil
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </span>
                        </template>
                        <template x-if="!isLastQuestion">
                            <span class="flex items-center gap-2">
                                Soal Berikutnya
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </span>
                        </template>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const gameElement = document.querySelector('[x-data*="questionGame"]');
        if (gameElement && gameElement.__x) {
            console.log('Game element found and initialized');
        }
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/mchyns/Documents/simantis/statistik_adventure/resources/views/game/gameplay.blade.php ENDPATH**/ ?>