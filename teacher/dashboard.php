<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('teacher');
$quizzes = loadJson('quizzes.json');
$myQuizzes = [];
$draftQuizzes = [];
$publishedQuizzes = [];
$archivedQuizzes = [];
$recentActivity = [];

foreach ($quizzes as $quiz) {
    if (($quiz['teacher_id'] ?? '') !== $_SESSION['user_id']) {
        continue;
    }

    $quiz['question_count'] = count(getQuizQuestions($quiz['quiz_id']));
    $myQuizzes[] = $quiz;
    $status = $quiz['status'] ?? 'published';

    if ($status === 'draft') {
        $draftQuizzes[] = $quiz;
    } elseif ($status === 'archived') {
        $archivedQuizzes[] = $quiz;
    } else {
        $publishedQuizzes[] = $quiz;
    }

    $activityLabels = [
        'created_at' => 'Created quiz',
        'edited_at' => 'Edited quiz',
        'published_at' => 'Published quiz',
        'archived_at' => 'Archived quiz'
    ];

    foreach ($activityLabels as $field => $label) {
        if (empty($quiz[$field])) {
            continue;
        }

        $activityTime = strtotime($quiz[$field]);
        if ($activityTime === false) {
            continue;
        }

        $recentActivity[] = [
            'title' => $quiz['title'],
            'action' => $label,
            'timestamp' => $activityTime
        ];
    }
}

usort($recentActivity, function ($first, $second) {
    return $second['timestamp'] <=> $first['timestamp'];
});
$recentActivity = array_slice($recentActivity, 0, 6);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="../style/css/style.css?v=20261241">
</head>
<body class="workspace-page dashboard-page">
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        <main class="app-main">
            <div class="container dashboard-container">
                <header class="dashboard-header">
                    <div>
                        <p class="eyebrow">Teacher workspace</p>
                        <h1>Welcome, <span class="dashboard-user-name"><?= htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8') ?></span></h1>
                        <p class="subtitle">Manage your quizzes and follow your students' progress.</p>
                    </div>
                    <div class="dashboard-actions">
                        <a class="button" href="create_quiz.php">
                            <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                                <path d="M12 5v14M5 12h14"></path>
                            </svg>
                            Create a Quiz
                        </a>
                        <a class="button secondary is-aqua-action" href="view_results.php">
                            <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                                <path d="M4 19V5M4 19h16M8 15v-4M13 15V7M18 15v-6"></path>
                            </svg>
                            View Results
                        </a>
                    </div>
                </header>

                <?php include __DIR__ . '/../includes/message.php'; ?>

                <section class="dashboard-summary" aria-label="Quiz summary">
                    <article class="summary-card">
                        <span class="summary-icon" aria-hidden="true">
                            <svg focusable="false" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="8.5"></circle>
                                <path d="m8 12 2.5 2.5L16 9"></path>
                            </svg>
                        </span>
                        <div>
                            <p class="summary-label">Published Quizzes</p>
                            <p class="summary-value"><?= count($publishedQuizzes) ?></p>
                        </div>
                    </article>
                    <article class="summary-card is-draft">
                        <span class="summary-icon" aria-hidden="true">
                            <svg focusable="false" viewBox="0 0 24 24">
                                <path d="m14.5 5.5 4 4M4 20l4.2-1 10.6-10.6a2.1 2.1 0 0 0-3-3L5.2 16 4 20Z"></path>
                                <path d="M12 20h8"></path>
                            </svg>
                        </span>
                        <div>
                            <p class="summary-label">Draft Quizzes</p>
                            <p class="summary-value"><?= count($draftQuizzes) ?></p>
                        </div>
                    </article>
                    <article class="summary-card is-total">
                        <span class="summary-icon" aria-hidden="true">
                            <svg focusable="false" viewBox="0 0 24 24">
                                <rect x="5" y="4" width="14" height="16" rx="2"></rect>
                                <path d="M8 8h8M8 12h8M8 16h5"></path>
                            </svg>
                        </span>
                        <div>
                            <p class="summary-label">Total Quizzes</p>
                            <p class="summary-value"><?= count($myQuizzes) ?></p>
                        </div>
                    </article>
                </section>

                <div class="dashboard-layout">
                    <div class="dashboard-quizzes">
                        <section class="dashboard-section">
                            <div class="section-title">
                                <h2>Published Quizzes</h2>
                                <span class="section-total"><?= count($publishedQuizzes) ?> total</span>
                            </div>
                            <?php if ($publishedQuizzes === []): ?>
                                <p class="dashboard-empty">No published quizzes yet.</p>
                            <?php else: ?>
                                <div class="dashboard-quiz-grid">
                                    <?php foreach ($publishedQuizzes as $quiz): ?>
                                        <article class="dashboard-quiz-card">
                                            <span class="quiz-status">Published</span>
                                            <h3><?= htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                            <p class="quiz-meta"><?= htmlspecialchars($quiz['subject'], ENT_QUOTES, 'UTF-8') ?></p>
                                            <div class="dashboard-quiz-details">
                                                <p class="dashboard-quiz-detail">
                                                    <span>Questions</span>
                                                    <strong><?= $quiz['question_count'] ?><?= isset($quiz['question_limit']) ? ' / ' . (int)$quiz['question_limit'] : '' ?></strong>
                                                </p>
                                                <p class="dashboard-quiz-detail">
                                                    <span>Quiz ID</span>
                                                    <strong class="quiz-id-copy">
                                                        <span class="quiz-id"><?= htmlspecialchars(getPublicQuizId($quiz), ENT_QUOTES, 'UTF-8') ?></span>
                                                        <button class="copy-quiz-id-button" type="button" data-copy-quiz-id="<?= htmlspecialchars(getPublicQuizId($quiz), ENT_QUOTES, 'UTF-8') ?>" aria-label="Copy Quiz ID" title="Copy Quiz ID">
                                                            <svg class="action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                                                                <rect x="8" y="8" width="12" height="12" rx="2"></rect>
                                                                <path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"></path>
                                                            </svg>
                                                        </button>
                                                        <span class="copy-feedback" aria-live="polite"></span>
                                                    </strong>
                                                </p>
                                            </div>
                                            <div class="action-row">
                                                <a class="button secondary is-aqua-action" href="preview_quiz.php?quiz_id=<?= urlencode($quiz['quiz_id']) ?>">
                                                    <svg class="action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                                                        <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"></path>
                                                        <path d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20M8 7h8M8 10h8"></path>
                                                    </svg>
                                                    View Quiz
                                                </a>
                                                <a class="button secondary is-aqua-action" href="view_results.php">
                                                    <svg class="action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                                                        <path d="M4 19V5M4 19h16M8 15v-4M13 15V7M18 15v-6"></path>
                                                    </svg>
                                                    View Results
                                                </a>
                                                <details class="dashboard-more">
                                                    <summary class="button">More actions</summary>
                                                    <div class="dashboard-more-menu">
                                                        <form method="POST" action="manage_quiz.php" onsubmit="return confirm('Archive this quiz? Students will no longer be able to access it. Existing results will be preserved.')">
                                                            <input type="hidden" name="quiz_id" value="<?= htmlspecialchars($quiz['quiz_id'], ENT_QUOTES, 'UTF-8') ?>">
                                                            <button class="is-aqua-action" type="submit" name="action" value="archive_quiz">
                                                                <svg class="action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                                                                    <path d="M4 7h16v13H4zM3 4h18v3H3zM9 11h6"></path>
                                                                </svg>
                                                                Archive quiz
                                                            </button>
                                                        </form>
                                                    </div>
                                                </details>
                                            </div>
                                        </article>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </section>

                        <section class="dashboard-section">
                            <div class="section-title">
                                <h2>Draft Quizzes</h2>
                                <span class="section-total"><?= count($draftQuizzes) ?> total</span>
                            </div>
                            <?php if ($draftQuizzes === []): ?>
                                <p class="dashboard-empty">No drafts yet. Create a quiz to get started.</p>
                            <?php else: ?>
                                <div class="dashboard-quiz-grid">
                                    <?php foreach ($draftQuizzes as $quiz): ?>
                                        <article class="dashboard-quiz-card">
                                            <span class="quiz-status is-draft">Draft</span>
                                            <h3><?= htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                            <p class="quiz-meta"><?= htmlspecialchars($quiz['subject'], ENT_QUOTES, 'UTF-8') ?></p>
                                            <div class="dashboard-quiz-details">
                                                <p class="dashboard-quiz-detail">
                                                    <span>Progress</span>
                                                    <strong><?= $quiz['question_count'] ?> / <?= (int)$quiz['question_limit'] ?> Questions</strong>
                                                </p>
                                            </div>
                                            <div class="action-row">
                                                <a class="button secondary is-aqua-action" href="encode_questions.php?quiz_id=<?= urlencode($quiz['quiz_id']) ?>">
                                                    <svg class="action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                                                        <path d="m14.5 5.5 4 4M4 20l4.2-1 10.6-10.6a2.1 2.1 0 0 0-3-3L5.2 16 4 20Z"></path>
                                                        <path d="M12 20h8"></path>
                                                    </svg>
                                                    Continue Editing
                                                </a>
                                                <a class="button secondary is-aqua-action" href="preview_quiz.php?quiz_id=<?= urlencode($quiz['quiz_id']) ?>">
                                                    <svg class="action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                                                        <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"></path>
                                                        <circle cx="12" cy="12" r="2.5"></circle>
                                                    </svg>
                                                    Preview Quiz
                                                </a>
                                                <form method="POST" action="manage_quiz.php" onsubmit="return confirm('Delete this draft and its questions?')">
                                                    <input type="hidden" name="quiz_id" value="<?= htmlspecialchars($quiz['quiz_id'], ENT_QUOTES, 'UTF-8') ?>">
                                                    <button class="button danger-action" type="submit" name="action" value="delete_draft">
                                                        <svg class="action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                                                            <path d="M4 7h16M10 11v6M14 11v6M5 7l1 14h12l1-14M9 7V4h6v3"></path>
                                                        </svg>
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </article>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </section>

                        <?php if ($archivedQuizzes !== []): ?>
                            <section class="dashboard-section">
                                <div class="section-title">
                                    <h2>Archived Quizzes</h2>
                                    <span class="section-total"><?= count($archivedQuizzes) ?> total</span>
                                </div>
                                <div class="dashboard-quiz-grid">
                                    <?php foreach ($archivedQuizzes as $quiz): ?>
                                        <article class="dashboard-quiz-card">
                                            <span class="quiz-status is-archived">Archived</span>
                                            <h3><?= htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                            <p class="quiz-meta"><?= htmlspecialchars($quiz['subject'], ENT_QUOTES, 'UTF-8') ?></p>
                                            <div class="dashboard-quiz-details">
                                                <p class="dashboard-quiz-detail">
                                                    <span>Questions</span>
                                                    <strong><?= $quiz['question_count'] ?></strong>
                                                </p>
                                                <p class="dashboard-quiz-detail">
                                                    <span>Quiz ID</span>
                                                    <strong class="quiz-id-copy">
                                                        <span class="quiz-id"><?= htmlspecialchars(getPublicQuizId($quiz), ENT_QUOTES, 'UTF-8') ?></span>
                                                        <button class="copy-quiz-id-button" type="button" data-copy-quiz-id="<?= htmlspecialchars(getPublicQuizId($quiz), ENT_QUOTES, 'UTF-8') ?>" aria-label="Copy Quiz ID" title="Copy Quiz ID">
                                                            <svg class="action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                                                                <rect x="8" y="8" width="12" height="12" rx="2"></rect>
                                                                <path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"></path>
                                                            </svg>
                                                        </button>
                                                        <span class="copy-feedback" aria-live="polite"></span>
                                                    </strong>
                                                </p>
                                            </div>
                                            <a class="button secondary is-aqua-action" href="preview_quiz.php?quiz_id=<?= urlencode($quiz['quiz_id']) ?>">
                                                <svg class="action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                                                    <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"></path>
                                                    <path d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20M8 7h8M8 10h8"></path>
                                                </svg>
                                                View Quiz
                                            </a>
                                        </article>
                                    <?php endforeach; ?>
                                </div>
                            </section>
                        <?php endif; ?>
                    </div>

                    <aside class="dashboard-activity" aria-labelledby="activity-heading">
                        <h2 id="activity-heading">Recent Activity</h2>
                        <?php if ($recentActivity === []): ?>
                            <p class="dashboard-empty">Your quiz activity will appear here.</p>
                        <?php else: ?>
                            <ol class="activity-list">
                                <?php foreach ($recentActivity as $activity): ?>
                                    <li class="activity-item">
                                        <p class="activity-action">
                                            <?= htmlspecialchars($activity['action'], ENT_QUOTES, 'UTF-8') ?>
                                            <strong><?= htmlspecialchars($activity['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                                        </p>
                                        <p class="activity-date"><?= date('M j, Y · g:i A', $activity['timestamp']) ?></p>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        <?php endif; ?>
                    </aside>
                </div>
            </div>
        </main>
    </div>
</body>
</html>