<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('teacher');
$quizzes = loadJson('quizzes.json');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Quizzes</title>
    <link rel="stylesheet" href="../style/css/style.css">
</head>
<body class="workspace-page">
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        <main class="app-main">
        <div class="container">

        <p class="eyebrow">Teacher workspace</p>
        <h1>Manage My Quizzes</h1>
        <p class="subtitle">Open a quiz to continue adding questions.</p>

        <?php foreach ($quizzes as $quiz): ?>
            <?php if ($quiz['teacher_id'] === $_SESSION['user_id']): ?>
                <div class="quiz-card">
                    <span class="badge">Quiz</span>
                    <h3><?= htmlspecialchars($quiz['title']) ?></h3>
                    <p class="quiz-meta"><?= htmlspecialchars($quiz['subject']) ?> &middot; ID: <span class="quiz-id"><?= htmlspecialchars($quiz['quiz_id']) ?></span></p>
                    <div class="quiz-id-actions">
                        <button class="button secondary" type="button" data-copy-quiz-id="<?= htmlspecialchars($quiz['quiz_id'], ENT_QUOTES) ?>">Copy ID</button>
                        <span class="copy-feedback" aria-live="polite"></span>
                    </div>
                    <a class="button" href="encode_questions.php?quiz_id=<?= urlencode($quiz['quiz_id']) ?>">Open Quiz</a>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

        <p class="form-footer"><a href="dashboard.php">Back to Dashboard</a></p>
        </div>
        </main>
    </div>
</body>
</html>