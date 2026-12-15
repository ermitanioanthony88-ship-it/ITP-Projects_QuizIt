<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('teacher');
$quizId = $_GET['quiz_id'] ?? $_POST['quiz_id'] ?? '';
$quiz = findQuiz($quizId);

if ($quiz === null || $quiz['teacher_id'] !== $_SESSION['user_id']) {
    setMessage('error', 'Quiz not found.');
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $questionText = trim($_POST['question'] ?? '');
    $choices = [
        'A' => trim($_POST['choice_a'] ?? ''),
        'B' => trim($_POST['choice_b'] ?? ''),
        'C' => trim($_POST['choice_c'] ?? ''),
        'D' => trim($_POST['choice_d'] ?? '')
    ];
    $answer = $_POST['answer'] ?? '';
    $error = validateQuestion($questionText, array_values($choices), $answer);

    if ($error !== '') {
        setMessage('error', $error);
    } else {
        $questions = loadJson('questions.json');
        $questions[] = [
            'question_id' => uniqid('q_'),
            'quiz_id' => $quizId,
            'question' => $questionText,
            'choices' => $choices,
            'answer' => $answer
        ];

        if (saveJson('questions.json', $questions)) {
            setMessage('success', 'Question saved. You can add another question.');
            header('Location: encode_questions.php?quiz_id=' . urlencode($quizId));
            exit;
        }
        setMessage('error', 'Could not save the question.');
    }
}

$allQuestions = loadJson('questions.json');
$count = 0;
foreach ($allQuestions as $q) {
    if ($q['quiz_id'] === $quizId) {
        $count++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Encode Questions</title>
    <link rel="stylesheet" href="../style/css/style.css">
</head>
<body class="workspace-page">
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        <main class="app-main">
        <div class="container">

        <p class="eyebrow">Quiz builder</p>
        <h1><?= htmlspecialchars($quiz['title']) ?></h1>
        <p class="subtitle"><?= htmlspecialchars($quiz['subject']) ?> &middot; Quiz ID: <span class="quiz-id"><?= htmlspecialchars($quizId) ?></span></p>
        <div class="quiz-id-actions">
            <button class="button secondary" type="button" data-copy-quiz-id="<?= htmlspecialchars($quizId, ENT_QUOTES) ?>">Copy ID</button>
            <span class="copy-feedback" aria-live="polite"></span>
        </div>
        <p class="question-count"><?= $count ?> question<?= $count === 1 ? '' : 's' ?> added</p>

        <?php include __DIR__ . '/../includes/message.php'; ?>

        <form method="POST" class="question-form">
            <input type="hidden" name="quiz_id" value="<?= htmlspecialchars($quizId) ?>">

            <div class="quiz-card">
                <label for="question">Question <?= $count + 1 ?></label>
                <textarea id="question" name="question" placeholder="Write your question here..." required></textarea>

                <div class="choice-fields">
                    <div>
                        <label for="choice_a">Choice A</label>
                        <input id="choice_a" name="choice_a" required>
                    </div>
                    <div>
                        <label for="choice_b">Choice B</label>
                        <input id="choice_b" name="choice_b" required>
                    </div>
                    <div>
                        <label for="choice_c">Choice C</label>
                        <input id="choice_c" name="choice_c" required>
                    </div>
                    <div>
                        <label for="choice_d">Choice D</label>
                        <input id="choice_d" name="choice_d" required>
                    </div>
                </div>

                <label for="answer">Correct Answer</label>
                <select id="answer" name="answer" required>
                    <option value="">Choose the correct choice</option>
                    <option value="A">Choice A</option>
                    <option value="B">Choice B</option>
                    <option value="C">Choice C</option>
                    <option value="D">Choice D</option>
                </select>

                <button type="submit">Save Question</button>
            </div>
        </form>

        <p class="form-footer"><a href="dashboard.php">Finish / Back to Dashboard</a></p>
        </div>
        </main>
    </div>
</body>
</html>