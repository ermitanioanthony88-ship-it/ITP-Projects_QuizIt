<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('teacher');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quizId = $_POST['quiz_id'] ?? '';
    $action = $_POST['action'] ?? '';
    $quiz = findQuiz($quizId);

    if ($quiz === null || $quiz['teacher_id'] !== $_SESSION['user_id']) {
        setMessage('error', 'Quiz not found.');
    } elseif ($action === 'delete_draft' && ($quiz['status'] ?? 'published') === 'draft') {
        $quizzes = loadJson('quizzes.json');
        $questions = loadJson('questions.json');
        $remainingQuizzes = [];
        $remainingQuestions = [];

        foreach ($quizzes as $savedQuiz) {
            if ($savedQuiz['quiz_id'] !== $quizId) {
                $remainingQuizzes[] = $savedQuiz;
            }
        }
        foreach ($questions as $question) {
            if (($question['quiz_id'] ?? '') !== $quizId) {
                $remainingQuestions[] = $question;
            }
        }

        if (!saveJson('quizzes.json', $remainingQuizzes)) {
            setMessage('error', 'Could not delete the draft.');
        } elseif (!saveJson('questions.json', $remainingQuestions)) {
            setMessage('error', 'The draft was deleted, but its saved questions could not be removed.');
        } else {
            setMessage('success', 'Draft deleted.');
        }
    } elseif ($action === 'archive_quiz' && isQuizPublished($quiz)) {
        $quizzes = loadJson('quizzes.json');
        foreach ($quizzes as $index => $savedQuiz) {
            if ($savedQuiz['quiz_id'] === $quizId) {
                $quizzes[$index]['status'] = 'archived';
                $quizzes[$index]['archived_at'] = date('Y-m-d H:i:s');
                break;
            }
        }

        if (saveJson('quizzes.json', $quizzes)) {
            setMessage('success', 'Quiz archived. Student results are preserved.');
        } else {
            setMessage('error', 'Could not archive the quiz.');
        }
    } else {
        setMessage('error', 'Choose a valid quiz action.');
    }

    header('Location: manage_quiz.php');
    exit;
}

$allQuizzes = loadJson('quizzes.json');
$draftQuizzes = [];
$publishedQuizzes = [];
$archivedQuizzes = [];
foreach ($allQuizzes as $quiz) {
    if ($quiz['teacher_id'] !== $_SESSION['user_id']) {
        continue;
    }

    $status = $quiz['status'] ?? 'published';
    if ($status === 'draft') {
        $draftQuizzes[] = $quiz;
    } elseif ($status === 'archived') {
        $archivedQuizzes[] = $quiz;
    } else {
        $publishedQuizzes[] = $quiz;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Quizzes</title>
    <link rel="stylesheet" href="../style/css/style.css?v=20261241">
</head>
<body class="workspace-page">
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        <main class="app-main">
        <div class="container">

        <p class="eyebrow">Teacher workspace</p>
        <h1>Manage My Quizzes</h1>
        <p class="subtitle">Continue drafts, preview quizzes, or review published quizzes.</p>
        <?php include __DIR__ . '/../includes/message.php'; ?>

        <div class="section-title">
            <h2>Draft Quizzes</h2>
            <span class="quiz-section-total"><?= count($draftQuizzes) ?> total</span>
        </div>
        <?php if ($draftQuizzes === []): ?>
            <p class="empty-state">No drafts yet. Create a quiz to begin.</p>
        <?php endif; ?>
        <?php foreach ($draftQuizzes as $quiz): ?>
            <?php $questionCount = count(getQuizQuestions($quiz['quiz_id'])); ?>
                <div class="quiz-card">
                    <span class="quiz-status is-draft">Draft</span>
                    <h3><?= htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="quiz-meta"><?= htmlspecialchars($quiz['subject'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="question-count"><?= $questionCount ?> / <?= (int)$quiz['question_limit'] ?> Questions</p>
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
                        <form method="POST" onsubmit="return confirm('Delete this draft and its questions?')">
                            <input type="hidden" name="quiz_id" value="<?= htmlspecialchars($quiz['quiz_id'], ENT_QUOTES, 'UTF-8') ?>">
                            <button class="button danger-action" type="submit" name="action" value="delete_draft">
                                <svg class="action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                                    <path d="M4 7h16M10 11v6M14 11v6M5 7l1 14h12l1-14M9 7V4h6v3"></path>
                                </svg>
                                Delete Draft
                            </button>
                        </form>
                    </div>
                </div>
        <?php endforeach; ?>

        <div class="section-title">
            <h2>Published Quizzes</h2>
            <span class="quiz-section-total"><?= count($publishedQuizzes) ?> total</span>
        </div>
        <?php if ($publishedQuizzes === []): ?>
            <p class="empty-state">No published quizzes yet.</p>
        <?php endif; ?>
        <?php foreach ($publishedQuizzes as $quiz): ?>
            <?php $questionCount = count(getQuizQuestions($quiz['quiz_id'])); ?>
                <div class="quiz-card">
                    <span class="quiz-status">Published</span>
                    <h3><?= htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="quiz-meta"><?= htmlspecialchars($quiz['subject'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="question-count">
                        <?= $questionCount ?><?= isset($quiz['question_limit']) ? ' / ' . (int)$quiz['question_limit'] : '' ?> Questions
                    </p>
                    <p class="quiz-id-line">
                        Quiz ID:
                        <span class="quiz-id-copy">
                            <span class="quiz-id"><?= htmlspecialchars(getPublicQuizId($quiz), ENT_QUOTES, 'UTF-8') ?></span>
                            <button class="copy-quiz-id-button" type="button" data-copy-quiz-id="<?= htmlspecialchars(getPublicQuizId($quiz), ENT_QUOTES, 'UTF-8') ?>" aria-label="Copy Quiz ID" title="Copy Quiz ID">
                                <svg class="action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                                    <rect x="8" y="8" width="12" height="12" rx="2"></rect>
                                    <path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"></path>
                                </svg>
                            </button>
                            <span class="copy-feedback" aria-live="polite"></span>
                        </span>
                    </p>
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
                        <form method="POST" onsubmit="return confirm('Archive this quiz? Students will no longer be able to access it. Existing results will be preserved.')">
                            <input type="hidden" name="quiz_id" value="<?= htmlspecialchars($quiz['quiz_id'], ENT_QUOTES, 'UTF-8') ?>">
                            <button class="button secondary is-aqua-action" type="submit" name="action" value="archive_quiz">
                                <svg class="action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                                    <path d="M4 7h16v13H4zM3 4h18v3H3zM9 11h6"></path>
                                </svg>
                                Archive Quiz
                            </button>
                        </form>
                    </div>
                </div>
        <?php endforeach; ?>

        <?php if ($archivedQuizzes !== []): ?>
            <div class="section-title">
                <h2>Archived Quizzes</h2>
                <span class="quiz-section-total"><?= count($archivedQuizzes) ?> total</span>
            </div>
            <?php foreach ($archivedQuizzes as $quiz): ?>
                <?php $questionCount = count(getQuizQuestions($quiz['quiz_id'])); ?>
                <div class="quiz-card">
                    <span class="quiz-status is-archived">Archived</span>
                    <h3><?= htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="quiz-meta"><?= htmlspecialchars($quiz['subject'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="question-count"><?= $questionCount ?> Questions</p>
                    <p class="quiz-id-line">
                        Quiz ID:
                        <span class="quiz-id-copy">
                            <span class="quiz-id"><?= htmlspecialchars(getPublicQuizId($quiz), ENT_QUOTES, 'UTF-8') ?></span>
                            <button class="copy-quiz-id-button" type="button" data-copy-quiz-id="<?= htmlspecialchars(getPublicQuizId($quiz), ENT_QUOTES, 'UTF-8') ?>" aria-label="Copy Quiz ID" title="Copy Quiz ID">
                                <svg class="action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                                    <rect x="8" y="8" width="12" height="12" rx="2"></rect>
                                    <path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"></path>
                                </svg>
                            </button>
                            <span class="copy-feedback" aria-live="polite"></span>
                        </span>
                    </p>
                    <a class="button secondary is-aqua-action" href="preview_quiz.php?quiz_id=<?= urlencode($quiz['quiz_id']) ?>">
                        <svg class="action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"></path>
                            <path d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20M8 7h8M8 10h8"></path>
                        </svg>
                        View Quiz
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        </div>
        </main>
    </div>
</body>
</html>