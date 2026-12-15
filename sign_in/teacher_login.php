<?php
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $error = validateLogin($email, $password);

    if ($error !== '') {
        setMessage('error', $error);
    } else {
        $account = findAccountByRole($email, 'teacher');

        if ($account !== null && password_verify($password, $account['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $account['id'];
            $_SESSION['name'] = $account['name'];
            $_SESSION['email'] = $account['email'];
            $_SESSION['role'] = $account['role'];
            $_SESSION['section'] = $account['section'];

            header('Location: ../teacher/dashboard.php');
            exit;
        }

        setMessage('error', 'Incorrect teacher email or password.');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Teacher Sign In | QuizIt</title>
    <link rel="stylesheet" href="../style/css/style.css">
</head>
<body class="auth-page">
    <div class="container form-container">
        <a class="brand auth-brand" href="../index.php">
            <img src="../assets/quizit-logo.webp" alt="">
            <span>QuizIt</span>
        </a>
        <p class="eyebrow">Teacher account</p>
        <h1>Teacher Sign In</h1>
        <p class="subtitle">Sign in to manage your quizzes and class results.</p>
        <?php include __DIR__ . '/../includes/message.php'; ?>

        <form method="POST">
            <label for="email">Email</label>
            <input class="input-with-icon input-email" id="email" type="email" name="email" placeholder="Enter your email address" required>

            <label for="password">Password</label>
            <div class="password-field">
                <input class="input-with-icon input-password" id="password" type="password" name="password" placeholder="Enter your password" required>
                <button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false"></button>
            </div>

            <button type="submit">Sign In as Teacher</button>
        </form>

        <div class="form-footer">
            <p>Need a teacher account? <a href="../registration/teacher_register.php">Register</a></p>
            <p><a href="../index.php">Back to role selection</a></p>
        </div>
    </div>
    <script src="../style/js/script.js" defer></script>
</body>
</html>
