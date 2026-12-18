<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('student');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $publicQuizId = strtoupper(trim($_POST['quiz_id'] ?? ''));
    $quiz = findPublishedQuiz($publicQuizId);

    if ($quiz === null) {
        setMessage('error', 'Published Quiz ID was not found.');
    } else {
        $questions = getQuizQuestions($quiz['quiz_id']);
        if ($questions === []) {
            setMessage('error', 'This quiz does not have questions yet.');
        } else {
            $_SESSION['active_quiz_id'] = $quiz['quiz_id'];
            header('Location: take_quiz.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enter Quiz ID</title>
    <link rel="stylesheet" href="../style/css/style.css?v=20261223">
</head>
<body class="workspace-page">
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        <main class="app-main">
            <div class="container form-container">
                <p class="eyebrow">Ready to learn?</p>
                <h1>Enter a Quiz ID</h1>
                <p class="subtitle">Enter the ID your teacher shared with you to find your quiz.</p>

                <?php include __DIR__ . '/../includes/message.php'; ?>

                <form method="POST">
                    <label for="quiz_id">Quiz ID from your teacher</label>
                    <input id="quiz_id" name="quiz_id" placeholder="For example, QZ-48291" required>
                    <button type="submit">Find Quiz <span aria-hidden="true">&rarr;</span></button>
                </form>

                <p class="form-footer"><a href="dashboard.php">Back to Dashboard</a></p>
            </div>
        </main>
    </div>
</body>
</html>