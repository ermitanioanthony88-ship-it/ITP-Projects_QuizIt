<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('teacher');

$resultIndexInput = $_GET['result_index'] ?? '';
$resultIndex = is_string($resultIndexInput) ? filter_var($resultIndexInput, FILTER_VALIDATE_INT) : false;
$results = readResults();
$myQuizIds = getTeacherQuizIds($_SESSION['user_id']);

if ($resultIndex === false || $resultIndex < 0 || !isset($results[$resultIndex]) || !in_array($results[$resultIndex]['quiz_id'] ?? '', $myQuizIds, true)) {
    setMessage('error', 'Result not found.');
    header('Location: view_results.php');
    exit;
}

$result = $results[$resultIndex];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Result</title>
    <link rel="stylesheet" href="../style/css/style.css?v=20261228">
</head>
<body class="workspace-page">
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        <main class="app-main">
        <div class="container">

        <p class="eyebrow">Teacher workspace</p>
        <h1>Student Result</h1>
        <p class="subtitle">Review this student's quiz submission.</p>

        <section class="score-card result-score-card">
            <h2><?= htmlspecialchars($result['quiz_title'] ?? '', ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="score-value">
                <?= htmlspecialchars($result['score'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                <span class="muted">/<?= htmlspecialchars($result['total_questions'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
            </p>
            <p>Your student's score</p>
        </section>

        <section class="result-detail-card">
            <h2>Submission details</h2>
            <dl class="result-detail-grid">
                <div>
                    <dt>Student</dt>
                    <dd><?= htmlspecialchars($result['student_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
                <div>
                    <dt>Email</dt>
                    <dd><?= htmlspecialchars($result['student_email'] ?? '', ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
                <div>
                    <dt>Student ID</dt>
                    <dd><?= htmlspecialchars(getResultStudentId($result), ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
                <div>
                    <dt>Section</dt>
                    <dd><?= htmlspecialchars($result['section'] ?? '', ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
                <div>
                    <dt>Quiz ID</dt>
                    <dd><?= htmlspecialchars($result['quiz_id'] ?? '', ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
                <div>
                    <dt>Submitted</dt>
                    <dd><?= htmlspecialchars($result['submitted_at'] ?? '', ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
            </dl>
        </section>

        <p class="form-footer"><a class="button secondary" href="view_results.php">Back to Results</a></p>
        </div>
        </main>
    </div>
</body>
</html>
