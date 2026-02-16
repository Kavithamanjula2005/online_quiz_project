<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: register.php");
    exit();
}

// Quiz questions
$questions = [
    [
        'question' => 'What does HTML stand for?',
        'options' => [
            'Hyper Text Markup Language',
            'High Tech Modern Language',
            'Hyperlink and Text Markup',
            'Home Tool Markup Language'
        ],
        'correct' => 0
    ],
    [
        'question' => 'Which language runs in a web browser?',
        'options' => ['PHP', 'Python', 'JavaScript', 'C++'],
        'correct' => 2
    ],
    [
        'question' => 'In CSS, what does "px" stand for?',
        'options' => ['pixel', 'package x', 'proportion x', 'print x-ray'],
        'correct' => 0
    ],
    [
        'question' => 'Which symbol is used for single-line comments in JavaScript?',
        'options' => ['//', '/*', '#', '<!--'],
        'correct' => 0
    ],
    [
        'question' => 'Which PHP function is used to get the length of a string?',
        'options' => ['strlen()', 'count()', 'size()', 'length()'],
        'correct' => 0
    ],
    [
        'question' => 'In Python, which keyword defines a function?',
        'options' => ['func', 'def', 'define', 'function'],
        'correct' => 1
    ],
    [
        'question' => 'What does SQL stand for?',
        'options' => [
            'Structured Query Language',
            'Simple Query Logic',
            'Standard Question Language',
            'Sequential Query Link'
        ],
        'correct' => 0
    ],
    [
        'question' => 'Which operator checks both value and type in JavaScript?',
        'options' => ['==', '===', '=', '!=='],
        'correct' => 1
    ],
    [
        'question' => 'Which HTML tag links a JavaScript file?',
        'options' => ['<js>', '<script>', '<link>', '<javascript>'],
        'correct' => 1
    ],
    [
        'question' => 'In PHP, what is the correct way to start a session?',
        'options' => ['session_start();', 'start_session();', 'Session::start();', 'session()->start();'],
        'correct' => 0
    ]
];

// Store questions in session for result calculation
$_SESSION['questions'] = $questions;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Quiz - QuizMaster Pro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📝 Programming Quiz</h1>
            <p>Answer all 10 questions</p>
        </div>
        
        <div class="content">
            <div class="user-info-bar">
                <div class="user-info">
                    <span class="user-icon">👤</span>
                    <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                </div>
                <div class="user-info">
                    <span class="email-icon">📧</span>
                    <span><?php echo htmlspecialchars($_SESSION['user_email']); ?></span>
                </div>
                <a href="logout.php" class="btn btn-small btn-danger">Logout</a>
            </div>
            
            <div class="quiz-container">
                <div class="progress-bar">
                    <div class="progress-fill" id="progressFill" style="width: 10%"></div>
                </div>
                <div class="question-counter" id="questionCounter">Question 1 of 10</div>
                
                <form id="quizForm" method="POST" action="result.php">
                    <div id="questionsContainer">
                        <?php foreach ($questions as $index => $q): ?>
                        <div class="question-card" id="question<?php echo $index; ?>" style="display: <?php echo $index === 0 ? 'block' : 'none'; ?>">
                            <h3><?php echo ($index + 1) . '. ' . $q['question']; ?></h3>
                            <div class="options">
                                <?php foreach ($q['options'] as $optIndex => $option): ?>
                                <label class="option">
                                    <input type="radio" name="q<?php echo $index; ?>" value="<?php echo $optIndex; ?>" 
                                           onchange="saveAnswer(<?php echo $index; ?>, <?php echo $optIndex; ?>)">
                                    <span class="option-text"><?php echo $option; ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="quiz-navigation">
                        <button type="button" class="btn btn-secondary" id="prevBtn" onclick="changeQuestion(-1)" disabled>← Previous</button>
                        <button type="button" class="btn btn-primary" id="nextBtn" onclick="changeQuestion(1)">Next →</button>
                    </div>
                    
                    <button type="submit" class="btn btn-success btn-block" id="submitBtn" disabled>📊 Submit Quiz & View Results</button>
                </form>
            </div>
        </div>
    </div>
    
    <script src="script.js"></script>
</body>
</html>