// YachayPlay Game Engine
// Local JavaScript game engine for educational mini-games

class GameEngine {
    constructor(data) {
        this.studentId = data.studentId;
        this.gameId = data.gameId;
        this.questions = data.questions;
        this.currentIndex = 0;
        this.score = 0;
        this.startTime = Date.now();
        this.answers = [];
    }

    getCurrentQuestion() {
        return this.questions[this.currentIndex];
    }

    selectOption(option) {
        const question = this.getCurrentQuestion();
        const isCorrect = option === question.correct_option;
        const points = isCorrect ? question.points : 0;
        
        const timeSpent = Math.floor((Date.now() - this.startTime) / 1000);
        
        this.answers.push({
            questionId: question.id,
            selectedOption: option,
            isCorrect: isCorrect,
            score: points,
            timeSpent: timeSpent
        });
        
        this.score += points;
        
        return {
            isCorrect,
            points,
            explanation: isCorrect ? question.explanation_es : question.explanation_es
        };
    }

    nextQuestion() {
        this.currentIndex++;
        return this.currentIndex < this.questions.length;
    }

    getProgress() {
        return {
            current: this.currentIndex + 1,
            total: this.questions.length,
            percentage: ((this.currentIndex + 1) / this.questions.length) * 100
        };
    }

    initializeProgress() {
        const progressBar = document.getElementById('progress-bar');
        const progressText = document.getElementById('progress-text');
        const progress = this.getProgress();
        
        if (progressBar) {
            progressBar.style.width = progress.percentage + '%';
        }
        if (progressText) {
            progressText.textContent = `${progress.current}/${progress.total}`;
        }
    }

    loadQuestionToDOM() {
        const question = this.getCurrentQuestion();
        
        // Update question text
        const questionEs = document.getElementById('question-es');
        const questionQu = document.getElementById('question-qu');
        
        if (questionEs) {
            questionEs.textContent = question.question_es;
        }
        if (questionQu) {
            if (question.question_qu) {
                questionQu.textContent = question.question_qu;
                questionQu.classList.remove('hidden');
            } else {
                questionQu.classList.add('hidden');
            }
        }
        
        // Update options
        const optionsContainer = document.getElementById('options-container');
        if (optionsContainer) {
            const options = {
                'a': question.option_a,
                'b': question.option_b,
                'c': question.option_c,
                'd': question.option_d
            };
            
            optionsContainer.innerHTML = '';
            
            Object.entries(options).forEach(([key, value]) => {
                const button = document.createElement('button');
                button.className = 'option-btn bg-gradient-to-r from-blue-100 to-blue-200 hover:from-blue-200 hover:to-blue-300 text-gray-800 font-bold py-6 px-8 rounded-2xl text-xl shadow-md transition-all duration-300 border-4 border-transparent hover:border-blue-400';
                button.dataset.option = key;
                button.dataset.questionId = question.id;
                button.dataset.correct = question.correct_option;
                button.innerHTML = `<span class="inline-block mr-2">${key.toUpperCase()}.</span> ${value}`;
                
                button.addEventListener('click', this.handleOptionClick.bind(this));
                
                optionsContainer.appendChild(button);
            });
        }
        
        // Reset feedback
        const feedback = document.getElementById('feedback');
        if (feedback) {
            feedback.classList.add('hidden');
            feedback.classList.remove('bg-green-100', 'bg-red-100');
        }
        
        // Update progress bar for current question
        this.initializeProgress();
    }

    handleOptionClick(event) {
        const button = event.currentTarget;
        const option = button.dataset.option;
        
        // Disable all buttons
        const optionButtons = document.querySelectorAll('.option-btn');
        optionButtons.forEach(btn => {
            btn.disabled = true;
            btn.classList.add('opacity-50', 'cursor-not-allowed');
            btn.removeEventListener('click', this.handleOptionClick);
        });
        
        // Check answer
        const result = this.selectOption(option);
        
        // Show feedback
        const feedback = document.getElementById('feedback');
        const feedbackText = document.getElementById('feedback-text');
        const explanation = document.getElementById('explanation');
        
        if (feedback && feedbackText && explanation) {
            feedback.classList.remove('hidden');
            feedback.classList.add(result.isCorrect ? 'bg-green-100' : 'bg-red-100');
            feedbackText.textContent = result.isCorrect ? '¡Correcto! 🎉' : 'Incorrecto 😔';
            feedbackText.classList.remove('text-green-800', 'text-red-800');
            feedbackText.classList.add(result.isCorrect ? 'text-green-800' : 'text-red-800');
            explanation.textContent = result.explanation;
        }
        
        // Update score
        const scoreDisplay = document.getElementById('score-display');
        if (scoreDisplay) {
            scoreDisplay.textContent = this.score + ' ⭐';
        }
        
        // Wait and move to next question or finish
        setTimeout(async () => {
            if (this.nextQuestion()) {
                this.loadQuestionToDOM();
            } else {
                await this.saveProgress();
                const results = this.getResults();
                window.location.href = `/yachayplay/estudiante/${this.studentId}/resultado/${this.gameId}`;
            }
        }, 2000);
    }

    async saveProgress() {
        for (const answer of this.answers) {
            try {
                const response = await fetch('/yachayplay/progreso/guardar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({
                        student_id: this.studentId,
                        game_id: this.gameId,
                        question_id: answer.questionId,
                        selected_option: answer.selectedOption,
                        is_correct: answer.isCorrect,
                        score: answer.score,
                        time_spent: answer.timeSpent
                    })
                });
                
                if (!response.ok) {
                    console.error('Error saving progress:', await response.text());
                }
            } catch (error) {
                console.error('Network error saving progress:', error);
            }
        }
    }

    getResults() {
        const correct = this.answers.filter(a => a.isCorrect).length;
        const total = this.answers.length;
        
        return {
            score: this.score,
            correct,
            incorrect: total - correct,
            total,
            accuracy: total > 0 ? (correct / total) * 100 : 0
        };
    }
}

// Initialize game when page loads
document.addEventListener('DOMContentLoaded', function() {
    if (typeof gameData !== 'undefined') {
        const game = new GameEngine(gameData);
        
        // Update score display
        const scoreDisplay = document.getElementById('score-display');
        if (scoreDisplay) {
            scoreDisplay.textContent = game.score + ' ⭐';
        }
        
        // Initialize progress bar
        game.initializeProgress();
        
        // Load first question dynamically
        game.loadQuestionToDOM();
        
        // Timer - starts when page loads and continues
        let seconds = 0;
        const timerElement = document.getElementById('timer');
        if (timerElement) {
            setInterval(() => {
                seconds++;
                const mins = Math.floor(seconds / 60).toString().padStart(2, '0');
                const secs = (seconds % 60).toString().padStart(2, '0');
                timerElement.textContent = `${mins}:${secs}`;
            }, 1000);
        }
    }
});
