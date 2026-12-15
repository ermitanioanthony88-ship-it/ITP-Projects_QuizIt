<?php
require_once __DIR__ . '/session.php';

define('JSON_FOLDER', __DIR__ . '/../database/json/');
define('CSV_FOLDER', __DIR__ . '/../database/csv/');

function loadJson($fileName) {
    $path = JSON_FOLDER . $fileName;
    if (!file_exists($path)) {
        return [];
    }

    $content = file_get_contents($path);
    $data = json_decode($content, true);

    return is_array($data) ? $data : [];
}

function saveJson($fileName, $data) {
    $path = JSON_FOLDER . $fileName;
    $json = json_encode($data, JSON_PRETTY_PRINT);

    return file_put_contents($path, $json, LOCK_EX) !== false;
}

function setMessage($type, $message) {
    $_SESSION[$type] = $message;
}

function requireLogin($role = '') {
    if (!isset($_SESSION['user_id'])) {
        setMessage('error', 'Please sign in first.');
        $loginPage = $role === 'student'
            ? '../sign_in/student_login.php'
            : ($role === 'teacher'
                ? '../sign_in/teacher_login.php'
                : '../index.php');
        header('Location: ' . $loginPage);
        exit;
    }
}

function requireRole($role) {
    requireLogin($role);

    if ($_SESSION['role'] !== $role) {
        setMessage('error', 'You are not allowed to open that page.');
        header('Location: ../index.php');
        exit;
    }
}

function validateRegistration($name, $email, $password, $confirmPassword, $role) {
    if ($name === '' || $email === '' || $password === '' || $confirmPassword === '') {
        return 'Please complete all fields.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email address.';
    }
    if ($password !== $confirmPassword) {
        return 'Passwords do not match.';
    }
    if (strlen($password) < 6) {
        return 'Password must be at least 6 characters.';
    }
    if ($role !== 'teacher' && $role !== 'student') {
        return 'Please select a valid account type.';
    }
    return '';
}

function validateLogin($email, $password) {
    if ($email === '' || $password === '') {
        return 'Enter your email and password.';
    }
    return '';
}

function findAccount($email) {
    $accounts = loadJson('accounts.json');

    foreach ($accounts as $account) {
        if (strtolower($account['email']) === strtolower($email)) {
            return $account;
        }
    }
    return null;
}

function findAccountByRole($email, $role) {
    $account = findAccount($email);

    if ($account !== null && $account['role'] === $role) {
        return $account;
    }

    return null;
}

function saveAccount($account) {
    $accounts = loadJson('accounts.json');
    $accounts[] = $account;

    if (!saveJson('accounts.json', $accounts)) {
        return false;
    }

    $csvFileName = $account['role'] === 'teacher'
        ? 'teacher_accounts.csv'
        : 'student_accounts.csv';
    $csvPath = CSV_FOLDER . $csvFileName;
    $isNewFile = !file_exists($csvPath) || filesize($csvPath) === 0;

    $file = fopen($csvPath, 'a');
    if ($file === false) {
        return false;
    }

    if (flock($file, LOCK_EX)) {
        if ($isNewFile) {
            fputcsv($file, ['id', 'name', 'email', 'role', 'section', 'created_at']);
        }
        fputcsv($file, [
            $account['id'],
            $account['name'],
            $account['email'],
            $account['role'],
            $account['section'],
            date('Y-m-d H:i:s')
        ]);
        flock($file, LOCK_UN);
    }

    fclose($file);
    return true;
}

function validateQuiz($title, $subject) {
    if (trim($title) === '' || trim($subject) === '') {
        return 'Enter the quiz title and subject.';
    }
    return '';
}

function findQuiz($quizId) {
    $quizzes = loadJson('quizzes.json');

    foreach ($quizzes as $quiz) {
        if ($quiz['quiz_id'] === $quizId) {
            return $quiz;
        }
    }
    return null;
}

function validateQuestion($question, $choices, $correctAnswer) {
    if (trim($question) === '') {
        return 'Enter the question.';
    }
    foreach ($choices as $choice) {
        if (trim($choice) === '') {
            return 'Complete all four choices.';
        }
    }
    if (!in_array($correctAnswer, ['A', 'B', 'C', 'D'], true)) {
        return 'Select the correct answer.';
    }
    return '';
}

function calculateScore($questions, $answers) {
    $score = 0;

    foreach ($questions as $index => $question) {
        $studentAnswer = $answers[$index] ?? '';
        if ($studentAnswer === $question['answer']) {
            $score++;
        }
    }
    return $score;
}

function saveResult($result) {
    $path = CSV_FOLDER . 'results.csv';
    $isNewFile = !file_exists($path) || filesize($path) === 0;

    $file = fopen($path, 'a');
    if ($file === false) {
        return false;
    }

    if (flock($file, LOCK_EX)) {
        if ($isNewFile) {
            fputcsv($file, ['student_name', 'student_email', 'section', 'quiz_id', 'quiz_title', 'score', 'total_questions', 'submitted_at']);
        }
        fputcsv($file, [
            $result['student_name'],
            $result['student_email'],
            $result['section'],
            $result['quiz_id'],
            $result['quiz_title'],
            $result['score'],
            $result['total_questions'],
            $result['submitted_at']
        ]);
        flock($file, LOCK_UN);
    }

    fclose($file);
    return true;
}

function readResults() {
    $path = CSV_FOLDER . 'results.csv';
    $results = [];

    if (!file_exists($path)) {
        return $results;
    }

    $file = fopen($path, 'r');
    if ($file !== false) {
        $headers = fgetcsv($file);
        while (($row = fgetcsv($file)) !== false) {
            if (count($row) === count($headers)) {
                $results[] = array_combine($headers, $row);
            }
        }
        fclose($file);
    }
    return $results;
}
?>