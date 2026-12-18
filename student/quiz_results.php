<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('student');
$result = $_SESSION['last_result'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quiz Result</title>
    <link rel="stylesheet" href="../style/css/style.css?v=20261223">
</head>
<body class="workspace-page">
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        <main class="app-main">
        <div class="container">

        <p class="eyebrow">Quiz complete</p>
        <h1>Your Result</h1>

        <?php if ($result !== null): ?>
            <div class="score-card">
                <h2><?= htmlspecialchars($result['quiz_title']) ?></h2>
                <span class="score-value"><?= htmlspecialchars($result['score']) ?><span class="muted">/<?= htmlspecialchars($result['total_questions']) ?></span></span>
                <p>Your score</p>
                <p class="muted">Submitted <?= htmlspecialchars($result['submitted_at']) ?></p>
            </div>
        <?php else: ?>
            <p>No recent result found in this session.</p>
        <?php endif; ?>

        <a class="button" href="dashboard.php">Back to Dashboard</a>
        </div>
        </main>
    </div>
</body>
</html>