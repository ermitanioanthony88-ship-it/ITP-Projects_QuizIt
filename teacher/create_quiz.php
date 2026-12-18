<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('teacher');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? "");
    $subject = trim($_POST['subject'] ?? "");
    $error = validateQuiz($title, $subject);
    $questionLimitInput = $_POST['question_limit'] ?? "";
    $questionLimit = is_string($questionLimitInput) ? filter_var($questionLimitInput, FILTER_VALIDATE_INT) : false;

    if ($error === "" && ($questionLimit === false || $questionLimit < 1)) {
        $error = "Number of questions must be a whole number of 1 or more.";
    }

    if ($error !== "") {
        setMessage("error", $error);
    } else {
        $quizzes = loadJson("quizzes.json");
        $quizId = generateQuizDraftId($quizzes);
        $quizzes[] = [
            'quiz_id' => $quizId,
            'public_quiz_id' => '',
            'title' => $title,
            'subject' => $subject,
            'question_limit' => $questionLimit,
            'status' => 'draft',
            'teacher_id' => $_SESSION['user_id'],
            'created_at' => date('Y-m-d H:i:s'),
            'edited_at' => ''
        ];

        //If done saving, continues to "encode_questions.php"
        if (saveJson("quizzes.json", $quizzes)) {
            setMessage("success", "Draft created. Add questions or return to My Quizzes to continue later.");
            header("Location: encode_questions.php?quiz_id=" . urlencode($quizId));
            exit;
        }
        setMessage("error", "Could not save the quiz.");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Quiz</title>
    <link rel="stylesheet" href="../style/css/style.css?v=20261225">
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

                <label for="question_limit">Number of Questions</label>
                <input class="question-limit-input" id="question_limit" name="question_limit" type="number" min="1" step="1" required>

                <button type="submit">Continue to Questions <span aria-hidden="true">&rarr;</span></button>
            </form>
            </div>
        </main>
    </div>
</body>
</html>