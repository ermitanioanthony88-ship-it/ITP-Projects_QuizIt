<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('teacher');
$quizzes = loadJson('quizzes.json');
$allQuestions = loadJson('questions.json');
$myQuizzes = [];
foreach ($quizzes as $quiz) {
    if ($quiz['teacher_id'] === $_SESSION['user_id']) {
        $myQuizzes[] = $quiz;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="../style/css/style.css">
</head>
<body class="workspace-page">
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        <main class="app-main">
        <div class="container">
        <p class="eyebrow">Teacher workspace</p>
        <h1>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h1>
        <p class="subtitle">Create quizzes and keep track of your students' progress.</p>
        <?php include __DIR__ . '/../includes/message.php'; ?>

        <div class="dashboard-actions">
            <a class="button" href="create_quiz.php">Create a Quiz</a>
            <a class="button secondary" href="view_results.php">View Results</a>
        </div>

        <div class="section-title">
            <h2>My Quizzes</h2>
            <span class="question-count"><?= count($myQuizzes) ?> total</span>
        </div>
        <?php if (count($myQuizzes) === 0): ?>
            <div class="empty-state">
                <h3>Your quiz workspace is ready</h3>
                <p>Create your first quiz to share it with your students.</p>
                <a class="button" href="create_quiz.php">Create a Quiz</a>
            </div>
        <?php endif; ?>

        <?php foreach ($myQuizzes as $quiz): ?>
            <div class="quiz-card">
                <span class="badge">Quiz</span>
                <h3><?= htmlspecialchars($quiz['title']) ?></h3>
                <p class="quiz-meta">Subject: <?= htmlspecialchars($quiz['subject']) ?></p>
                <?php
                $questionCount = count(array_filter($allQuestions, function ($question) use ($quiz) {
                    return $question['quiz_id'] === $quiz['quiz_id'];
                }));
                ?>
                <p class="quiz-meta"><?= $questionCount ?> question<?= $questionCount === 1 ? '' : 's' ?></p>
                <p>Quiz ID: <span class="quiz-id"><?= htmlspecialchars($quiz['quiz_id']) ?></span></p>
                <div class="quiz-id-actions">
                    <button class="button secondary" type="button" data-copy-quiz-id="<?= htmlspecialchars($quiz['quiz_id'], ENT_QUOTES) ?>">Copy ID</button>
                    <span class="copy-feedback" aria-live="polite"></span>
                </div>
                <div class="action-row">
                    <a class="button" href="encode_questions.php?quiz_id=<?= urlencode($quiz['quiz_id']) ?>">Add Questions</a>
                    <a class="button secondary" href="manage_quiz.php">Manage Quizzes</a>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
        </main>
    </div>
</body>
</html>