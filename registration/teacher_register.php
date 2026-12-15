<?php
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $name = trim($firstName . ' ' . $lastName);
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $role = 'teacher';

    $error = $firstName === '' || $lastName === ''
        ? 'Please enter both your first and last name.'
        : validateRegistration($name, $email, $password, $confirmPassword, $role);

    if ($error !== '') {
        setMessage('error', $error);
    } elseif (findAccount($email) !== null) {
        setMessage('error', 'That email is already registered.');
    } else {
        $account = [
            'id' => uniqid('user_'),
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
            'section' => ''
        ];

        if (saveAccount($account)) {
            setMessage('success', 'Teacher account created. You can now sign in.');
            header('Location: ../sign_in/teacher_login.php');
            exit;
        }
        setMessage('error', 'Could not save the teacher account.');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Teacher Registration | QuizIt</title>
    <link rel="stylesheet" href="../style/css/style.css">
</head>
<body class="auth-page">
    <div class="container form-container">
        <a class="brand auth-brand" href="../index.php">
            <img src="../assets/quizit-logo.webp" alt="">
            <span>QuizIt</span>
        </a>
        <p class="eyebrow">Teacher account</p>
        <h1>Teacher Registration</h1>
        <p class="subtitle">Create an account to build and share classroom quizzes.</p>
        <?php include __DIR__ . '/../includes/message.php'; ?>

        <form method="POST">
            <div class="name-fields">
                <div class="name-field">
                    <label for="first_name">First Name</label>
                    <input class="input-with-icon input-person" id="first_name" type="text" name="first_name" autocomplete="given-name" placeholder="First name" required>
                </div>
                <div class="name-field">
                    <label for="last_name">Last Name</label>
                    <input class="input-with-icon input-person" id="last_name" type="text" name="last_name" autocomplete="family-name" placeholder="Last name" required>
                </div>
            </div>

            <label for="email">Email</label>
            <input class="input-with-icon input-email" id="email" type="email" name="email" placeholder="Enter your email address" required>

            <label for="password">Password</label>
            <div class="password-field">
                <input class="input-with-icon input-password" id="password" type="password" name="password" placeholder="Enter your password" required>
                <button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false"></button>
            </div>

            <label for="confirm_password">Confirm Password</label>
            <div class="password-field">
                <input class="input-with-icon input-password" id="confirm_password" type="password" name="confirm_password" placeholder="Confirm your password" required>
                <button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false"></button>
            </div>

            <button type="submit">Register as Teacher</button>
        </form>

        <div class="form-footer">
            <p>Already registered? <a href="../sign_in/teacher_login.php">Teacher sign in</a></p>
            <p><a href="../index.php">Back to role selection</a></p>
        </div>
    </div>
    <script src="../style/js/script.js" defer></script>
</body>
</html>
