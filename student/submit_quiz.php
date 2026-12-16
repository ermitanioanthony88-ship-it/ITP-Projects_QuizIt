<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('student');

$quizId = $_SESSION['active_quiz_id'] ?? '';
$quiz = findQuiz($quizId);
if ($quiz === null || !isQuizPublished($quiz) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    unset($_SESSION['active_quiz_id']);
    setMessage('error', 'Invalid quiz submission.');
    header('Location: dashboard.php');
    exit;
}

$quizQuestions = getQuizQuestions($quizId);

$answers = $_POST['answers'] ?? [];
$score = calculateScore($quizQuestions, $answers);
$studentId = $_SESSION['student_id'] ?? '';
if ($studentId === '') {
    $studentAccount = findAccountByRole($_SESSION['email'], 'student');
    $studentId = $studentAccount['student_id'] ?? '';
}

$result = [
    'student_name' => $_SESSION['name'],
    'student_id' => $studentId,
    'student_email' => $_SESSION['email'],
    'section' => $_SESSION['section'],
    'quiz_id' => getPublicQuizId($quiz),
    'quiz_title' => $quiz['title'],
    'score' => $score,
    'total_questions' => count($quizQuestions),
    'submitted_at' => date('Y-m-d H:i:s')
];

if (saveResult($result)) {
    $_SESSION['last_result'] = $result;
    unset($_SESSION['active_quiz_id']);
    header('Location: quiz_results.php');
    exit;
}

setMessage('error', 'Could not save your result. Please contact your teacher.');
header('Location: dashboard.php');
exit;
?>