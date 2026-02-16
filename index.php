<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizMaster Pro - Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📝 QuizMaster Pro</h1>
            <p>Test Your Programming Knowledge</p>
        </div>
        
        <div class="content">
            <div class="welcome-card">
                <h2>Welcome to QuizMaster Pro! 🎯</h2>
                <p>Challenge yourself with 10 programming questions and see your results in a beautiful pie chart.</p>
                
                <div class="features">
                    <div class="feature">
                        <span class="feature-icon">📋</span>
                        <h3>Simple Registration</h3>
                        <p>Just your name and email to start</p>
                    </div>
                    <div class="feature">
                        <span class="feature-icon">❓</span>
                        <h3>10 Questions</h3>
                        <p>Programming fundamentals</p>
                    </div>
                    <div class="feature">
                        <span class="feature-icon">📊</span>
                        <h3>Pie Chart Results</h3>
                        <p>Visual representation of your score</p>
                    </div>
                </div>
                
                <a href="register.php" class="btn btn-primary">Start Quiz →</a>
            </div>
        </div>
    </div>
</body>
</html>