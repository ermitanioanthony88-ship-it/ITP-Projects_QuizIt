<?php
    require_once __DIR__ . '/../includes/functions.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        unset($_SESSION['field_messages'], $_SESSION['form_values']);

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $error = validateLogin($email, $password);

        if ($error !== '') {
            if ($email === '') {
                setFieldMessage('email', 'Enter your email address.');
            }
            if ($password === '') {
                setFieldMessage('password', 'Enter your password.');
            }

            setFormValues(['email' => $email]);
            header('Location: student_login.php');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            setFormValues(['email' => $email], 'email');
            setFieldMessage('email', 'Enter a valid email address.');
            header('Location: student_login.php');
            exit;
        }

        $account = findAccountByRole($email, 'student');

        if ($account !== null && password_verify($password, $account['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $account['id'];
            $_SESSION['name'] = $account['name'];
            $_SESSION['email'] = $account['email'];
            $_SESSION['role'] = $account['role'];
            $_SESSION['section'] = $account['section'];
            $_SESSION['student_id'] = $account['student_id'] ?? '';

            header('Location: ../student/dashboard.php');
            exit;
        }

        setFormValues(['email' => $email]);
        setFieldMessage('password', 'Email or password is incorrect.');
        header('Location: student_login.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Sign In | QuizIt</title>
    <link rel="stylesheet" href="../style/css/style.css?v=20261223">
</head>
<body class="auth-page">
    <div class="container form-container">
        <a class="brand auth-brand" href="../index.php">
            <span class="brand-mark"><img src="../assets/quizit-logo.webp" alt=""></span>
            <span>QuizIt</span>
        </a>
        <p class="eyebrow">Student account</p>
        <h1>Student Sign In</h1>
        <p class="subtitle">Sign in to enter your Quiz ID and take a quiz.</p>
        <?php include __DIR__ . '/../includes/message.php'; ?>

        <form method="POST">
            <label for="email">Email</label>
            <input class="input-with-icon input-email" id="email" type="email" name="email" placeholder="Enter your email address" value="<?= formValue('email') ?>" required>
            <?= renderFieldMessage('email') ?>

            <label for="password">Password</label>
            <div class="password-field">
                <input class="input-with-icon input-password" id="password" type="password" name="password" placeholder="Enter your password" required>
                <button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false"></button>
            </div>
            <?= renderFieldMessage('password') ?>

            <button type="submit">Sign In as Student</button>
        </form>
        <?php clearFormValues(); ?>

        <div class="form-footer">
            <p>Need a student account? <a href="../registration/student_register.php">Register</a></p>
            <p><a href="../index.php">Back to role selection</a></p>
        </div>
    </div>
    <script src="../style/js/script.js" defer></script>
</body>
</html>
