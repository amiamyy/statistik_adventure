import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Game Timer Component
window.gameTimer = function(duration, onTimeUp) {
    return {
        timeLeft: duration,
        isRunning: false,
        interval: null,

        start() {
            this.isRunning = true;
            this.interval = setInterval(() => {
                if (this.timeLeft > 0) {
                    this.timeLeft--;
                } else {
                    this.stop();
                    if (typeof onTimeUp === 'function') {
                        onTimeUp();
                    }
                }
            }, 1000);
        },

        stop() {
            this.isRunning = false;
            if (this.interval) {
                clearInterval(this.interval);
            }
        },

        reset() {
            this.stop();
            this.timeLeft = duration;
        },

        get formattedTime() {
            const minutes = Math.floor(this.timeLeft / 60);
            const seconds = this.timeLeft % 60;
            return `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        },

        get isWarning() {
            return this.timeLeft <= 10;
        }
    };
};

// Question Component
window.questionGame = function(questions, levelSlug) {
    return {
        // Initialize all properties with default values first
        questions: Array.isArray(questions) ? questions : [],
        levelSlug: levelSlug || '',
        currentQuestionIndex: 0,
        selectedAnswer: null,
        isSubmitting: false,
        showResult: false,
        isCorrect: false,
        explanation: '',
        score: 0,
        startTime: Date.now(),
        hintUsed: false,
        hintText: '',
        timeLeft: 3600,
        timerInterval: null,
        isGameActive: false,
        
        // Computed properties as methods that can be called safely
        get currentQuestion() {
            if (!this.questions || this.questions.length === 0) {
                return null;
            }
            return this.questions[this.currentQuestionIndex] || null;
        },

        get progress() {
            if (!this.questions || this.questions.length === 0) return 0;
            return ((this.currentQuestionIndex / this.questions.length) * 100).toFixed(0);
        },

        get isLastQuestion() {
            if (!this.questions || this.questions.length === 0) return true;
            return this.currentQuestionIndex === this.questions.length - 1;
        },

        get formattedTime() {
            const minutes = Math.floor(this.timeLeft / 60);
            const seconds = this.timeLeft % 60;
            return `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        },

        get isWarning() {
            return this.timeLeft <= 300;
        },

        init() {
            console.log('=== Game Initialized ===');
            console.log('Questions count:', this.questions?.length || 0);
            console.log('Questions data:', this.questions);
            console.log('Level slug:', this.levelSlug);
            console.log('Current question index:', this.currentQuestionIndex);
            console.log('Current question:', this.currentQuestion);
            
            if (!this.questions || this.questions.length === 0) {
                console.error('ERROR: No questions found!');
            } else {
                console.log('First question:', this.questions[0]);
            }
        },

        startTimer() {
            if (this.timerInterval) return; // Already running
            this.isGameActive = true;
            this.timerInterval = setInterval(() => {
                if (this.timeLeft > 0) {
                    this.timeLeft--;
                } else {
                    this.stopTimer();
                    this.endGame();
                }
            }, 1000);
        },

        stopTimer() {
            if (this.timerInterval) {
                clearInterval(this.timerInterval);
                this.timerInterval = null;
            }
            this.isGameActive = false;
        },

        endGame() {
            alert('Waktu habis! Permainan berakhir.');
            window.location.href = `/game/play/${this.levelSlug}/result`;
        },

        selectAnswer(answerId) {
            if (!this.showResult) {
                this.selectedAnswer = answerId;
            }
        },

        async submitAnswer() {
            if (!this.selectedAnswer || this.isSubmitting) return;

            this.isSubmitting = true;
            const timeTaken = Math.floor((Date.now() - this.startTime) / 1000);

            try {
                const response = await fetch(`/game/play/${this.levelSlug}/submit`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        question_id: this.currentQuestion.id,
                        answer_id: this.selectedAnswer,
                        time_taken: timeTaken
                    })
                });

                const result = await response.json();

                this.isCorrect = result.is_correct;
                this.explanation = result.explanation;
                this.showResult = true;

                if (result.is_correct) {
                    this.score += result.score_earned;
                }

            } catch (error) {
                console.error('Error submitting answer:', error);
                alert('Terjadi kesalahan. Silakan coba lagi.');
            } finally {
                this.isSubmitting = false;
            }
        },

        nextQuestion() {
            if (this.isLastQuestion) {
                // Redirect to result page
                window.location.href = `/game/play/${this.levelSlug}/result`;
            } else {
                this.currentQuestionIndex++;
                this.selectedAnswer = null;
                this.showResult = false;
                this.isCorrect = false;
                this.explanation = '';
                this.startTime = Date.now();
                this.hintUsed = false;
                this.hintText = '';
            }
        },

        async useHint() {
            if (this.hintUsed || this.showResult) return;

            try {
                const response = await fetch(`/game/play/${this.levelSlug}/hint`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        question_id: this.currentQuestion.id
                    })
                });

                const result = await response.json();

                if (result.success) {
                    this.hintUsed = true;
                    this.hintText = result.hint;
                } else {
                    alert(result.message);
                }

            } catch (error) {
                console.error('Error getting hint:', error);
                alert('Terjadi kesalahan. Silakan coba lagi.');
            }
        }
    };
};

// Confetti Animation (for success)
window.showConfetti = function() {
    // Simple confetti effect - can be enhanced with a library
    const duration = 3 * 1000;
    const animationEnd = Date.now() + duration;
    const defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 9999 };

    function randomInRange(min, max) {
        return Math.random() * (max - min) + min;
    }

    // Create confetti elements
    const colors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'];
    const confettiCount = 50;

    for (let i = 0; i < confettiCount; i++) {
        const confetti = document.createElement('div');
        confetti.className = 'confetti';
        confetti.style.cssText = `
            position: fixed;
            width: 10px;
            height: 10px;
            background-color: ${colors[Math.floor(Math.random() * colors.length)]};
            left: ${randomInRange(0, window.innerWidth)}px;
            top: -10px;
            opacity: 1;
            transform: rotate(${randomInRange(0, 360)}deg);
            animation: confetti-fall ${randomInRange(2, 4)}s linear;
        `;
        document.body.appendChild(confetti);

        setTimeout(() => confetti.remove(), 4000);
    }
};

// Add confetti animation CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes confetti-fall {
        to {
            transform: translateY(${window.innerHeight + 10}px) rotate(${Math.random() * 360}deg);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', () => {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
});

// Start Alpine.js AFTER all components are defined
Alpine.start();
