<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('teacher');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $error = validateQuiz($title, $subject);

    if ($error !== '') {
        setMessage('error', $error);
    } else {
        $quizzes = loadJson('quizzes.json');
        $quizId = strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
        $quizzes[] = [
            'quiz_id' => $quizId,
            'title' => $title,
            'subject' => $subject,
            'teacher_id' => $_SESSION['user_id'],
            'created_at' => date('Y-m-d H:i:s')
        ];

        if (saveJson('quizzes.json', $quizzes)) {
            setMessage('success', 'Quiz created. Your Quiz ID is ' . $quizId);
            header('Location: encode_questions.php?quiz_id=' . urlencode($quizId));
            exit;
        }
        setMessage('error', 'Could not save the quiz.');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Quiz</title>
    <link rel="stylesheet" href="../style/css/style.css">
</head>
<body class="workspace-page">
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        <main class="app-main">
        <div class="container form-container">
        <p class="eyebrow">Teacher workspace</p>
        <h1>Create a Quiz</h1>
        <p class="subtitle">Start with a title and subject. You can add questions next.</p>
        <?php include __DIR__ . '/../includes/message.php'; ?>

        <form method="POST">
            <label for="title">Quiz Title</label>
            <input id="title" name="title" required>

            <label for="subject">Subject</label>
            <input id="subject" name="subject" required>

            <button type="submit">Create Quiz <span aria-hidden="true">&rarr;</span></button>
        </form>

        <p class="form-footer"><a href="dashboard.php">Back to Dashboard</a></p>
        </div>
        </main>
    </div>
</body>
</html>