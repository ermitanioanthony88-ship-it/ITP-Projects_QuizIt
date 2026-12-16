<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('teacher');

$results = readResults();
$myQuizIds = getTeacherQuizIds($_SESSION['user_id']);
$quizIdFilter = is_string($_GET['quiz_id'] ?? null) ? trim($_GET['quiz_id']) : '';
$studentFilter = is_string($_GET['student'] ?? null) ? trim($_GET['student']) : '';
$sectionFilter = is_string($_GET['section'] ?? null) ? trim($_GET['section']) : '';
$filters = [
    'quiz_id' => $quizIdFilter,
    'student' => $studentFilter,
    'section' => $sectionFilter
];
$filterQuery = http_build_query($filters);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_result') {
    $resultIndexInput = $_POST['result_index'] ?? '';
    $resultIndex = is_string($resultIndexInput) ? filter_var($resultIndexInput, FILTER_VALIDATE_INT) : false;

    if ($resultIndex === false || $resultIndex < 0 || !isset($results[$resultIndex]) || !in_array($results[$resultIndex]['quiz_id'] ?? '', $myQuizIds, true)) {
        setMessage('error', 'Result not found.');
    } elseif (deleteResultRow($resultIndex, $results[$resultIndex])) {
        setMessage('success', 'Result deleted.');
    } else {
        setMessage('error', 'Could not delete the result.');
    }

    header('Location: view_results.php?' . $filterQuery);
    exit;
}

$visibleResults = filterTeacherResults($results, $myQuizIds, $quizIdFilter, $studentFilter, $sectionFilter);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quiz Results</title>
    <link rel="stylesheet" href="../style/css/style.css?v=20261241">
</head>
<body class="workspace-page">
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        <main class="app-main">
        <div class="container">

        <p class="eyebrow">Teacher workspace</p>
        <h1>Student Results</h1>
        <p class="subtitle">Review scores from students who completed your quizzes.</p>

        <?php include __DIR__ . '/../includes/message.php'; ?>

        <form class="results-filter-form" method="GET">
            <div class="results-filter-fields">
                <div>
                    <label for="quiz_id">Quiz ID</label>
                    <input id="quiz_id" name="quiz_id" value="<?= htmlspecialchars($quizIdFilter, ENT_QUOTES, 'UTF-8') ?>" placeholder="Enter Quiz ID">
                </div>
                <div>
                    <label for="student">Student</label>
                    <input id="student" name="student" value="<?= htmlspecialchars($studentFilter, ENT_QUOTES, 'UTF-8') ?>" placeholder="Name or Student ID">
                </div>
                <div>
                    <label for="section">Section</label>
                    <input id="section" name="section" value="<?= htmlspecialchars($sectionFilter, ENT_QUOTES, 'UTF-8') ?>" placeholder="Enter section">
                </div>
            </div>
            <div class="results-filter-actions">
                <button class="filter-button" type="submit">
                    <svg aria-hidden="true" viewBox="0 0 24 24" focusable="false">
                        <circle cx="10.8" cy="10.8" r="6.8"></circle>
                        <path d="m16 16 5 5"></path>
                    </svg>
                    <span>Filter</span>
                </button>
                <a class="button secondary" href="view_results.php">Clear</a>
            </div>
        </form>

        <div class="results-toolbar">
            <p class="results-count"><?= count($visibleResults) ?> result(s)</p>
            <a class="button" href="export_results.php?<?= htmlspecialchars($filterQuery, ENT_QUOTES, 'UTF-8') ?>">Download CSV</a>
        </div>

        <?php if ($visibleResults === []): ?>
            <p class="empty-state">No results match your filters.</p>
        <?php else: ?>
            <div class="results-table-wrap">
                <table class="results-table">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Student ID</th>
                            <th>Section</th>
                            <th>Quiz ID</th>
                            <th>Score</th>
                            <th>Total Items</th>
                            <th>Date Submitted</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($visibleResults as $visibleResult): ?>
                        <?php $result = $visibleResult['result']; ?>
                        <tr>
                            <td><?= htmlspecialchars($result['student_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($result['student_id'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($result['section'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($result['quiz_id'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($result['score'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($result['total_questions'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($result['submitted_at'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <div class="results-actions">
                                    <a class="button secondary" href="view_result.php?result_index=<?= urlencode((string)$visibleResult['index']) ?>">View</a>
                                    <form method="POST" action="view_results.php?<?= htmlspecialchars($filterQuery, ENT_QUOTES, 'UTF-8') ?>" onsubmit="return confirm('Delete this student submission? This cannot be undone.')">
                                        <input type="hidden" name="result_index" value="<?= (int)$visibleResult['index'] ?>">
                                        <button class="button result-delete-button danger-action" type="submit" name="action" value="delete_result">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        </div>
        </main>
    </div>
</body>
</html>
