<?php
require_once __DIR__ . "/includes/session.php";
if (isset($_SESSION["user_id"])) {
    if ($_SESSION["role"] === "teacher") {
        header("Location: teacher/dashboard.php");
    } else {
        header("Location: student/dashboard.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QuizIt</title>
    <link rel="stylesheet" href="style/css/style.css?v=20261223">
</head>
<body class="home-page">
    <header class="home-header">
        <a class="brand" href="index.php">
            <span class="brand-mark"><img src="assets/quizit-logo.webp" alt=""></span>
            <span>QuizIt</span>
        </a>
        <p>Quiz maker &amp; learning platform</p>
    </header>

    <main class="home-hero">
        <section class="hero-content">
            <p class="eyebrow">Create. Share. Learn.</p>
            <h1>
                Make Learning<br> <!-- Words in style/js/script.js -->
                More <span class="rotating-word" aria-live="polite" aria-atomic="true">Engaging</span>.
            </h1>
            <p class="hero-description">
                Create quizzes, share them with your class, and review results—all in one place.
            </p>

            <div class="hero-actions" aria-label="Choose your role">
                <a class="hero-button hero-button-primary" href="sign_in/teacher_login.php">
                    <span class="hero-button-title">Teacher</span>
                    <span class="hero-button-description">Create and manage classroom quizzes.</span>
                </a>
                <a class="hero-button hero-button-secondary" href="sign_in/student_login.php">
                    <span class="hero-button-title">Student</span>
                    <span class="hero-button-description">Join your class and take shared quizzes.</span>
                </a>
            </div>
        </section>
    </main>
<script src="style/js/script.js?v=20261216" defer></script>
</body>
</html>