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

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="my_quiz_results.csv"');
$output = fopen('php://output', 'w');
fputcsv($output, ['student_name', 'student_email', 'section', 'quiz_id', 'quiz_title', 'score', 'total_questions', 'submitted_at']);
foreach ($results as $result) {
    if (in_array($result['quiz_id'], $myQuizIds, true)) {
        fputcsv($output, $result);
    }
}
fclose($output);
exit;
?>