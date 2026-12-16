<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('teacher');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: manage_quiz.php');
    exit;
}

$quizId = $_POST['quiz_id'] ?? '';
$quiz = findQuiz($quizId);

if ($quiz === null || $quiz['teacher_id'] !== $_SESSION['user_id']) {
    setMessage('error', 'Quiz not found.');
    header('Location: manage_quiz.php');
    exit;
}

if (($quiz['status'] ?? 'published') !== 'draft') {
    setMessage('error', 'Only a draft quiz can be published.');
    header('Location: manage_quiz.php');
    exit;
}

$questions = getQuizQuestions($quizId);
$questionLimit = (int)($quiz['question_limit'] ?? 0);
if ($questionLimit < 1 || count($questions) !== $questionLimit) {
    setMessage('error', 'Add all required questions before publishing.');
    header('Location: preview_quiz.php?quiz_id=' . urlencode($quizId));
    exit;
}

$quizzes = loadJson('quizzes.json');
$publicQuizId = generatePublicQuizId($quizzes);
$quizFound = false;
foreach ($quizzes as $index => $savedQuiz) {
    if ($savedQuiz['quiz_id'] === $quizId && $savedQuiz['teacher_id'] === $_SESSION['user_id']) {
        $quizzes[$index]['public_quiz_id'] = $publicQuizId;
        $quizzes[$index]['status'] = 'published';
        $quizzes[$index]['published_at'] = date('Y-m-d H:i:s');
        $quizFound = true;
        break;
    }
}

if (!$quizFound) {
    setMessage('error', 'Quiz not found.');
    header('Location: manage_quiz.php');
    exit;
}

if (saveJson('quizzes.json', $quizzes)) {
    setMessage('success', 'Quiz published. Your Quiz ID is ' . $publicQuizId);
    header('Location: manage_quiz.php');
    exit;
}

setMessage('error', 'Could not publish the quiz.');
header('Location: preview_quiz.php?quiz_id=' . urlencode($quizId));
exit;
