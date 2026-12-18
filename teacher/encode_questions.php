<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('teacher');
$quizId = $_GET['quiz_id'] ?? $_POST['quiz_id'] ?? '';
$quiz = findQuiz($quizId);

if ($quiz === null || $quiz['teacher_id'] !== $_SESSION['user_id']) {
    setMessage('error', 'Quiz not found.');
    header('Location: manage_quiz.php');
    exit;
}

$status = $quiz['status'] ?? 'published';

if ($status !== 'draft') {
    setMessage('error', $status === 'published' ? 'This quiz has been published and cannot be edited.' : 'Archived quizzes cannot be edited.');
    header('Location: manage_quiz.php');
    exit;
}

$maxChoiceLength = 200;
$allQuestions = loadJson('questions.json');
$quizQuestions = getQuizQuestions($quizId);
$editingQuestionId = $_GET['edit_question'] ?? $_POST['question_id'] ?? '';
$editingQuestion = null;

foreach ($quizQuestions as $question) {
    if ($question['question_id'] === $editingQuestionId) {
        $editingQuestion = $question;
        break;
    }
}

$questionText = trim($_POST['question'] ?? '');
$choices = [
    'A' => trim($_POST['choice_a'] ?? ''),
    'B' => trim($_POST['choice_b'] ?? ''),
    'C' => trim($_POST['choice_c'] ?? ''),
    'D' => trim($_POST['choice_d'] ?? '')
];

$answer = $_POST['answer'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $editingQuestion !== null) {
    $questionText = $editingQuestion['question'];
    $choices = $editingQuestion['choices'];
    $answer = $editingQuestion['answer'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_draft') {
        setMessage('success', 'Draft saved. Continue editing whenever you are ready.');
        header('Location: manage_quiz.php');
        exit;
    }

    if ($action === 'delete_question') {
        $questionId = $_POST['question_id'] ?? '';
        $remainingQuestions = [];
        $questionFound = false;

        foreach ($allQuestions as $question) {
            if ($question['quiz_id'] === $quizId && $question['question_id'] === $questionId) {
                $questionFound = true;
                continue;
            }
            $remainingQuestions[] = $question;
        }

        if (!$questionFound) {
            setMessage('error', 'Question not found.');
        } elseif (!saveJson('questions.json', $remainingQuestions)) {
            setMessage('error', 'Could not delete the question.');
        } else {
            if (updateQuizActivity($quizId, 'edited_at')) {
                setMessage('success', 'Question deleted.');
            } else {
                setMessage('error', 'Question deleted, but the activity date could not be saved.');
            }
            header('Location: encode_questions.php?quiz_id=' . urlencode($quizId));
            exit;
        }
    } elseif ($action === 'add_question' || $action === 'update_question') {
        $error = validateQuestion($questionText, array_values($choices), $answer, $maxChoiceLength);
        $questionId = $_POST['question_id'] ?? '';
        $questionIndex = null;

        if ($action === 'add_question' && count($quizQuestions) >= (int)$quiz['question_limit']) {
            $error = 'The question limit has been reached.';
        }

        if ($action === 'update_question') {
            foreach ($allQuestions as $index => $question) {
                if ($question['quiz_id'] === $quizId && $question['question_id'] === $questionId) {
                    $questionIndex = $index;
                    break;
                }
            }

            if ($questionIndex === null) {
                $error = 'Question not found.';
            }
        }

        if ($error !== '') {
            setMessage('error', $error);
        } else {
            $questionData = [
                'question' => $questionText,
                'choices' => $choices,
                'answer' => $answer
            ];

            if ($action === 'add_question') {
                $questionData['question_id'] = uniqid('q_');
                $questionData['quiz_id'] = $quizId;
                $allQuestions[] = $questionData;
            } else {
                $allQuestions[$questionIndex] = array_merge($allQuestions[$questionIndex], $questionData);
            }

            if (saveJson('questions.json', $allQuestions)) {
                if (updateQuizActivity($quizId, 'edited_at')) {
                    setMessage('success', $action === 'add_question' ? 'Question added.' : 'Question updated.');
                } else {
                    setMessage('error', 'Question saved, but the activity date could not be saved.');
                }
                header('Location: encode_questions.php?quiz_id=' . urlencode($quizId));
                exit;
            }
            setMessage('error', 'Could not save the question.');
        }
    } else {
        setMessage('error', 'Choose a valid question action.');
    }
}

$count = count($quizQuestions);
$questionLimit = (int)$quiz['question_limit'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Encode Questions</title>
    <link rel="stylesheet" href="../style/css/style.css?v=20261241">
</head>
<body class="workspace-page">
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        <main class="app-main">
            <div class="container">

                <p class="eyebrow">Quiz builder</p>
                <h1><?= htmlspecialchars($quiz['title']) ?></h1>
                <p class="subtitle"><?= htmlspecialchars($quiz['subject']) ?> &middot; Draft</p>
                <div class="question-progress">
                    <div class="question-progress-heading">
                        <span>Question progress</span>
                        <strong><?= $count ?> / <?= $questionLimit ?> Questions Added</strong>
                    </div>
                    <progress class="question-progress-bar" value="<?= min($count, $questionLimit) ?>" max="<?= $questionLimit ?>" aria-label="Questions added">
                        <?= $count ?> / <?= $questionLimit ?>
                    </progress>
                </div>

                <?php include __DIR__ . '/../includes/message.php'; ?>

                <div class="action-row">
                    <form method="POST">
                        <input type="hidden" name="quiz_id" value="<?= htmlspecialchars($quizId, ENT_QUOTES, 'UTF-8') ?>">
                        <button class="button secondary" type="submit" name="action" value="save_draft">Save Draft</button>
                    </form>
                    <a class="button secondary" href="preview_quiz.php?quiz_id=<?= urlencode($quizId) ?>">Preview Quiz</a>
                </div>

                <?php if ($editingQuestion !== null || $count < $questionLimit): ?>
                    <form method="POST" class="question-form">
                        <input type="hidden" name="quiz_id" value="<?= htmlspecialchars($quizId, ENT_QUOTES, 'UTF-8') ?>">
                        <?php if ($editingQuestion !== null): ?>
                            <input type="hidden" name="question_id" value="<?= htmlspecialchars($editingQuestionId, ENT_QUOTES, 'UTF-8') ?>">
                        <?php endif; ?>

                        <div class="quiz-card">
                            <label for="question"><?= $editingQuestion !== null ? 'Edit Question' : 'Question ' . ($count + 1) ?></label>
                            <textarea id="question" name="question" data-auto-resize placeholder="Write your question here..." required><?= htmlspecialchars($questionText, ENT_QUOTES, 'UTF-8') ?></textarea>

                            <div class="choice-fields">
                                <div>
                                    <label for="choice_a">Choice A</label>
                                    <textarea id="choice_a" name="choice_a" data-auto-resize rows="1" maxlength="<?= $maxChoiceLength ?>" required><?= htmlspecialchars($choices['A'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                </div>
                                <div>
                                    <label for="choice_b">Choice B</label>
                                    <textarea id="choice_b" name="choice_b" data-auto-resize rows="1" maxlength="<?= $maxChoiceLength ?>" required><?= htmlspecialchars($choices['B'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                </div>
                                <div>
                                    <label for="choice_c">Choice C</label>
                                    <textarea id="choice_c" name="choice_c" data-auto-resize rows="1" maxlength="<?= $maxChoiceLength ?>" required><?= htmlspecialchars($choices['C'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                </div>
                                <div>
                                    <label for="choice_d">Choice D</label>
                                    <textarea id="choice_d" name="choice_d" data-auto-resize rows="1" maxlength="<?= $maxChoiceLength ?>" required><?= htmlspecialchars($choices['D'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                </div>
                            </div>

                            <label id="answer-label" for="answer">Correct Answer</label>
                            <div class="custom-prefix-select" data-prefix-select>
                                <select class="input-with-icon input-answer prefix-select" id="answer" name="answer" required>
                                    <option value="" <?= $answer === '' ? 'selected' : '' ?> hidden>Choose the correct choice</option>
                                    <option value="A" <?= $answer === 'A' ? 'selected' : '' ?>>Choice A</option>
                                    <option value="B" <?= $answer === 'B' ? 'selected' : '' ?>>Choice B</option>
                                    <option value="C" <?= $answer === 'C' ? 'selected' : '' ?>>Choice C</option>
                                    <option value="D" <?= $answer === 'D' ? 'selected' : '' ?>>Choice D</option>
                                </select>
                                <button class="input-answer prefix-select-trigger" id="answer-trigger" type="button" role="combobox" data-prefix-trigger aria-haspopup="listbox" aria-expanded="false" aria-required="true" aria-controls="answer-listbox" aria-labelledby="answer-label answer-value" data-placeholder="<?= $answer === '' ? 'true' : 'false' ?>" hidden>
                                    <span id="answer-value" data-prefix-value>Choose the correct choice</span>
                                </button>
                                <div class="prefix-select-listbox" id="answer-listbox" role="listbox" aria-labelledby="answer-label" hidden></div>
                                <span class="prefix-select-error" id="answer-error" role="alert" hidden>Please select the correct answer.</span>
                            </div>

                            <button type="submit" name="action" value="<?= $editingQuestion !== null ? 'update_question' : 'add_question' ?>">
                                <?= $editingQuestion !== null ? 'Update Question' : 'Add Question' ?>
                            </button>
                            <?php if ($editingQuestion !== null): ?>
                                <a class="button secondary" href="encode_questions.php?quiz_id=<?= urlencode($quizId) ?>">Cancel Edit</a>
                            <?php endif; ?>
                        </div>
                    </form>
                <?php else: ?>
                    <p class="empty-state">The question limit is reached. Edit or delete a question to make changes.</p>
                <?php endif; ?>

                <!-- This Break Block is a Quick Fix, Quiz Cards are blocking Option D from being visible -->
                <br><br><br>

                <h2>Saved Questions</h2>
                <?php if ($quizQuestions === []): ?>
                    <p class="empty-state">No questions saved yet. Your draft will keep its progress as you add questions.</p>
                <?php endif; ?>

                <?php foreach ($quizQuestions as $index => $question): ?>
                    <div class="quiz-card">
                        <p class="eyebrow">Question <?= $index + 1 ?></p>
                        <h3><?= htmlspecialchars($question['question'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <ul>
                            <?php foreach ($question['choices'] as $letter => $choice): ?>
                                <li><?= htmlspecialchars($letter . '. ' . $choice, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <p><strong>Correct answer:</strong> <?= htmlspecialchars($question['answer'], ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="action-row">
                            <a class="button secondary" href="encode_questions.php?quiz_id=<?= urlencode($quizId) ?>&amp;edit_question=<?= urlencode($question['question_id']) ?>">Edit Question</a>
                            
                            <form method="POST" onsubmit="return confirm('Delete this question?')">
                                <input type="hidden" name="quiz_id" value="<?= htmlspecialchars($quizId, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="question_id" value="<?= htmlspecialchars($question['question_id'], ENT_QUOTES, 'UTF-8') ?>">
                                <button class="button danger-action" type="submit" name="action" value="delete_question">
                                    <!-- where did you even get this???  -->
                                    <svg class="action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                                        <path d="M4 7h16M10 11v6M14 11v6M5 7l1 14h12l1-14M9 7V4h6v3"></path>
                                    </svg>
                                    Delete Question
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
    <script src="../style/js/script.js?v=20261238" defer></script>
</body>
</html>