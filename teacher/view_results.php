<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('teacher');
$results = readResults();
$quizzes = loadJson('quizzes.json');
$myQuizIds = [];
foreach ($quizzes as $quiz) {
    if ($quiz['teacher_id'] === $_SESSION['user_id']) {
        $myQuizIds[] = $quiz['quiz_id'];
    }
}
$sectionFilter = trim($_GET['section'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quiz Results</title>
    <link rel="stylesheet" href="../style/css/style.css">
</head>
<body class="workspace-page">
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        <main class="app-main">
        <div class="container">

        <p class="eyebrow">Teacher workspace</p>
        <h1>Student Results</h1>
        <p class="subtitle">Review scores from students who completed your quizzes.</p>

        <form method="GET">
            <label for="section">Filter by Section</label>
            <input id="section" name="section" value="<?= htmlspecialchars($sectionFilter) ?>" placeholder="Enter section">
            <button type="submit">Filter</button>
        </form>

        <a class="button" href="export_results.php">Export My Results to CSV</a>

        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Section</th>
                    <th>Quiz</th>
                    <th>Score</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($results as $result): ?>
                <?php if (in_array($result['quiz_id'], $myQuizIds, true) && ($sectionFilter === '' || strtolower($result['section']) === strtolower($sectionFilter))): ?>
                    <tr>
                        <td><?= htmlspecialchars($result['student_name']) ?></td>
                        <td><?= htmlspecialchars($result['section']) ?></td>
                        <td><?= htmlspecialchars($result['quiz_title']) ?></td>
                        <td>
                            <?= htmlspecialchars($result['score']) ?>/<?= htmlspecialchars($result['total_questions']) ?>
                        </td>
                        <td><?= htmlspecialchars($result['submitted_at']) ?></td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
            </tbody>
        </table>

        <p class="form-footer"><a href="dashboard.php">Back to Dashboard</a></p>
        </div>
        </main>
    </div>
</body>
</html>