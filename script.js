// Quiz state
let currentQuestion = 0;
const totalQuestions = 10;
let answers = new Array(totalQuestions).fill(null);

// Initialize quiz
document.addEventListener('DOMContentLoaded', function() {
    loadSavedAnswers();
    updateNavigation();
    updateProgressBar();
});

// Load saved answers from localStorage
function loadSavedAnswers() {
    const saved = localStorage.getItem('quizAnswers');
    if (saved) {
        answers = JSON.parse(saved);
        // Restore selected options
        answers.forEach((answer, index) => {
            if (answer !== null) {
                const radio = document.querySelector(`input[name="q${index}"][value="${answer}"]`);
                if (radio) {
                    radio.checked = true;
                }
            }
        });
    }
    checkCompletion();
}

// Save answers to localStorage
function saveAnswer(questionIndex, answerIndex) {
    answers[questionIndex] = answerIndex;
    localStorage.setItem('quizAnswers', JSON.stringify(answers));
    checkCompletion();
    updateProgressBar();
}

// Change question
function changeQuestion(direction) {
    const newIndex = currentQuestion + direction;
    if (newIndex >= 0 && newIndex < totalQuestions) {
        // Hide current question
        document.getElementById(`question${currentQuestion}`).style.display = 'none';
        
        // Show new question
        currentQuestion = newIndex;
        document.getElementById(`question${currentQuestion}`).style.display = 'block';
        
        // Update navigation buttons
        updateNavigation();
        
        // Update counter
        document.getElementById('questionCounter').textContent = 
            `Question ${currentQuestion + 1} of ${totalQuestions}`;
    }
}

// Update navigation buttons
function updateNavigation() {
    document.getElementById('prevBtn').disabled = currentQuestion === 0;
    document.getElementById('nextBtn').disabled = currentQuestion === totalQuestions - 1;
}

// Update progress bar
function updateProgressBar() {
    const answeredCount = answers.filter(a => a !== null).length;
    const progress = (answeredCount / totalQuestions) * 100;
    document.getElementById('progressFill').style.width = progress + '%';
}

// Check if all questions are answered
function checkCompletion() {
    const allAnswered = answers.every(a => a !== null);
    document.getElementById('submitBtn').disabled = !allAnswered;
}

// Form submission handler
document.getElementById('quizForm').addEventListener('submit', function(e) {
    if (!answers.every(a => a !== null)) {
        e.preventDefault();
        alert('Please answer all questions before submitting!');
        return;
    }
    
    // Clear localStorage after successful submission
    localStorage.removeItem('quizAnswers');
});

// Add keyboard navigation
document.addEventListener('keydown', function(e) {
    if (e.key === 'ArrowLeft' && currentQuestion > 0) {
        changeQuestion(-1);
    } else if (e.key === 'ArrowRight' && currentQuestion < totalQuestions - 1) {
        changeQuestion(1);
    }
});

// Prevent form resubmission on page refresh
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}