<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('teacher');

$quizId = $_GET['quiz_id'] ?? '';
$quiz = findQuiz($quizId);

if ($quiz === null || $quiz['teacher_id'] !== $_SESSION['user_id']) {
    setMessage('error', 'Quiz not found.');
    header('Location: manage_quiz.php');
    exit;
}

$status = $quiz['status'] ?? 'published';
$questions = getQuizQuestions($quizId);
$questionCount = count($questions);
$questionLimit = (int)($quiz['question_limit'] ?? 0);
$canPublish = $status === 'draft' && $questionLimit > 0 && $questionCount === $questionLimit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Preview Quiz | QuizIt</title>
    <link rel="stylesheet" href="../style/css/style.css?v=20261241">
</head>
<body class="workspace-page">
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        <main class="app-main">
        <div class="container">
            <p class="eyebrow">Teacher preview · <?= htmlspecialchars(ucfirst($status), ENT_QUOTES, 'UTF-8') ?></p>
            <h1><?= htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="subtitle">
                <?= htmlspecialchars($quiz['subject'], ENT_QUOTES, 'UTF-8') ?>
                &middot;
                <?php if ($questionLimit > 0): ?>
                    <?= $questionCount ?> / <?= $questionLimit ?> Questions
                <?php else: ?>
                    <?= $questionCount ?> Questions
                <?php endif; ?>
            </p>

            <?php include __DIR__ . '/../includes/message.php'; ?>

            <?php if ($status === 'draft'): ?>
                <div class="action-row">
                    <a class="button secondary" href="encode_questions.php?quiz_id=<?= urlencode($quizId) ?>">Edit Quiz</a>
                    <form method="POST" action="publish_quiz.php">
                        <input type="hidden" name="quiz_id" value="<?= htmlspecialchars($quizId, ENT_QUOTES, 'UTF-8') ?>">
                        <button class="button" type="submit"<?= $canPublish ? '' : ' disabled' ?>>Publish Quiz</button>
                    </form>
                </div>
                <?php if (!$canPublish): ?>
                    <p class="subtitle">Add all <?= $questionLimit ?> questions before publishing.</p>
                <?php endif; ?>
            <?php elseif ($status === 'published'): ?>
                <p class="message notice" role="alert">This quiz is published and can no longer be edited.</p>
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
                <a class="button secondary" href="manage_quiz.php">My Quizzes</a>
            <?php else: ?>
                <p class="subtitle">This quiz is archived and is not available to students.</p>
                <a class="button secondary" href="manage_quiz.php">My Quizzes</a>
            <?php endif; ?>

            <?php if ($questions === []): ?>
                <p class="empty-state">No questions have been added yet.</p>
            <?php endif; ?>

            <?php foreach ($questions as $index => $question): ?>
                <div class="quiz-card">
                    <p class="eyebrow">Question <?= $index + 1 ?></p>
                    <h3><?= htmlspecialchars($question['question'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <?php foreach ($question['choices'] as $letter => $choice): ?>
                        <p><?= htmlspecialchars($letter . '. ' . $choice, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endforeach; ?>
                    <p><strong>Correct answer:</strong> <?= htmlspecialchars($question['answer'], ENT_QUOTES, 'UTF-8') ?>
                        <?php if (isset($question['choices'][$question['answer']])): ?>
                            &mdash; <?= htmlspecialchars($question['choices'][$question['answer']], ENT_QUOTES, 'UTF-8') ?>
                        <?php endif; ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
        </main>
    </div>
</body>
</html>
