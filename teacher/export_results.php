<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('teacher');

$sectionFilter = is_string($_GET['section'] ?? null) ? trim($_GET['section']) : '';
$quizIdFilter = is_string($_GET['quiz_id'] ?? null) ? trim($_GET['quiz_id']) : '';
$studentFilter = is_string($_GET['student'] ?? null) ? trim($_GET['student']) : '';
$results = filterTeacherResults(
    readResults(),
    getTeacherQuizIds($_SESSION['user_id']),
    $quizIdFilter,
    $studentFilter,
    $sectionFilter
);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="my_quiz_results.csv"');
$output = fopen('php://output', 'w');
if ($output === false) {
    http_response_code(500);
    exit('Could not create the CSV file.');
}

fputcsv($output, ['student_name', 'student_id', 'section', 'quiz_id', 'score', 'total_items', 'date_submitted']);
foreach ($results as $visibleResult) {
    $result = $visibleResult['result'];
    fputcsv($output, [
        $result['student_name'] ?? '',
        $result['student_id'] ?? '',
        $result['section'] ?? '',
        $result['quiz_id'] ?? '',
        $result['score'] ?? '',
        $result['total_questions'] ?? '',
        $result['submitted_at'] ?? ''
    ]);
}
fclose($output);
exit;
