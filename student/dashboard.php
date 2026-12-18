<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('student');

$recentResults = array_values(array_filter(readResults(), function ($result) {
    return $result['student_email'] === $_SESSION['email'];
}));

$recentResult = count($recentResults) > 0 ? end($recentResults) : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../style/css/style.css?v=20261223">
</head>
<body class="workspace-page">
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        <main class="app-main">
            <div class="container">
                <p class="eyebrow">Student workspace</p>
                <h1>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h1>
                <p class="subtitle">Section: <span class="badge"><?= htmlspecialchars($_SESSION['section']) ?></span></p>

                <?php include __DIR__ . '/../includes/message.php'; ?>

                <div class="dashboard-actions">
                    <a class="button" href="enter_quiz_id.php">Enter a Quiz ID</a>
                </div>

                <div class="section-title">
                    <h2>Recent Result</h2>
                </div>
                <?php if ($recentResult !== null): ?>
                    <div class="quiz-card">
                        <span class="badge">Submitted</span>
                        <h3><?= htmlspecialchars($recentResult['quiz_title']) ?></h3>
                        <p>
                            Score:
                            <strong><?= htmlspecialchars($recentResult['score']) ?>/<?= htmlspecialchars($recentResult['total_questions']) ?></strong>
                        </p>
                        <p class="quiz-meta">Submitted <?= htmlspecialchars($recentResult['submitted_at']) ?></p>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <h3>No results yet</h3>
                        <p>Your submitted quiz results will appear here.</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>