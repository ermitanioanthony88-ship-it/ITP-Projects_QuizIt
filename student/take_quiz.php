<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('student');
$quizId = $_SESSION['active_quiz_id'] ?? '';
$quiz = findQuiz($quizId);
if ($quiz === null || !isQuizPublished($quiz)) {
    unset($_SESSION['active_quiz_id']);
    setMessage('error', 'Please enter a valid published Quiz ID.');
    header('Location: enter_quiz_id.php');
    exit;
}
$quizQuestions = getQuizQuestions($quizId);

if ($quizQuestions === []) {
    unset($_SESSION['active_quiz_id']);
    setMessage('error', 'This quiz does not have questions yet.');
    header('Location: enter_quiz_id.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Take Quiz</title>
    <link rel="stylesheet" href="../style/css/style.css?v=20261223">
</head>
<body class="workspace-page">
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        <main class="app-main">
            <div class="container">

                <p class="eyebrow">Your quiz</p>
                <h1><?= htmlspecialchars($quiz['title']) ?></h1>
                <p class="subtitle"><?= htmlspecialchars($quiz['subject']) ?> &middot; <?= count($quizQuestions) ?> questions</p>

                <form method="POST" action="submit_quiz.php">
                    <?php foreach ($quizQuestions as $index => $question): ?>
                        <div class="quiz-card">
                            <p class="eyebrow">Question <?= $index + 1 ?></p>
                            <h3><?= htmlspecialchars($question['question']) ?></h3>
                            <?php foreach ($question['choices'] as $letter => $choice): ?>
                                <label class="choice">
                                    <input type="radio" name="answers[<?= $index ?>]" value="<?= htmlspecialchars($letter) ?>" required>
                                    <?= $letter ?>. <?= htmlspecialchars($choice) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>

                    <button type="submit" onclick="return confirm('Submit your answers?')">Submit Quiz</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>