<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: register.php");
    exit();
}

// Calculate score
$score = 0;
$total_questions = count($_SESSION['questions']);
$user_answers = [];

for ($i = 0; $i < $total_questions; $i++) {
    if (isset($_POST['q' . $i])) {
        $answer = (int)$_POST['q' . $i];
        $user_answers[$i] = $answer;
        if ($answer === $_SESSION['questions'][$i]['correct']) {
            $score++;
        }
    }
}

// Save result to database
$user_id = $_SESSION['user_id'];
$insert_query = "INSERT INTO results (user_id, score, total_questions) VALUES ($user_id, $score, $total_questions)";
mysqli_query($conn, $insert_query);

// Calculate percentage
$percentage = ($score / $total_questions) * 100;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Results - QuizMaster Pro</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Your Quiz Results</h1>
            <p><?php echo htmlspecialchars($_SESSION['user_name']); ?> · <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
        </div>
        
        <div class="content">
            <div class="result-summary">
                <div class="score-circle <?php echo $percentage >= 70 ? 'success' : ($percentage >= 40 ? 'warning' : 'danger'); ?>">
                    <span class="score-number"><?php echo $score; ?>/<?php echo $total_questions; ?></span>
                </div>
                
                <div class="score-details">
                    <h2>You scored <?php echo $score; ?> out of <?php echo $total_questions; ?></h2>
                    <p class="percentage"><?php echo round($percentage, 1); ?>% Correct</p>
                    
                    <?php if ($percentage >= 70): ?>
                        <p class="message success-message">🎉 Excellent work! You have strong programming knowledge!</p>
                    <?php elseif ($percentage >= 40): ?>
                        <p class="message warning-message">📚 Good effort! Keep learning and you'll master it!</p>
                    <?php else: ?>
                        <p class="message error-message">💪 Don't give up! Practice makes perfect!</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="chart-container">
                <canvas id="resultChart"></canvas>
            </div>
            
            <div class="action-buttons">
                <a href="quiz.php" class="btn btn-primary">🔄 Try Again</a>
                <a href="index.php" class="btn btn-secondary">🏠 Home</a>
            </div>
        </div>
    </div>
    
    <script>
        // Create pie chart
        const ctx = document.getElementById('resultChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Correct (<?php echo $score; ?>)', 'Incorrect (<?php echo $total_questions - $score; ?>)'],
                datasets: [{
                    data: [<?php echo $score; ?>, <?php echo $total_questions - $score; ?>],
                    backgroundColor: ['#4CAF50', '#f44336'],
                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { size: 14 }
                        }
                    },
                    title: {
                        display: true,
                        text: 'Your Performance Overview',
                        font: { size: 16, weight: 'bold' }
                    }
                }
            }
        });
    </script>
</body>
</html>