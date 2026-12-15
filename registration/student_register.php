<?php
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $name = trim($firstName . ' ' . $lastName);
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $role = 'student';
    $section = trim($_POST['section'] ?? '');

    $error = $firstName === '' || $lastName === ''
        ? 'Please enter both your first and last name.'
        : validateRegistration($name, $email, $password, $confirmPassword, $role);

    if ($error === '' && $section === '') {
        $error = 'Please enter your section.';
    }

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
            'section' => $section
        ];

        if (saveAccount($account)) {
            setMessage('success', 'Student account created. You can now sign in.');
            header('Location: ../sign_in/student_login.php');
            exit;
        }
        setMessage('error', 'Could not save the student account.');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Registration | QuizIt</title>
    <link rel="stylesheet" href="../style/css/style.css">
</head>
<body class="auth-page">
    <div class="container form-container">
        <a class="brand auth-brand" href="../index.php">
            <img src="../assets/quizit-logo.webp" alt="">
            <span>QuizIt</span>
        </a>
        <p class="eyebrow">Student account</p>
        <h1>Student Registration</h1>
        <p class="subtitle">Join your class and take quizzes shared by your teacher.</p>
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

            <label for="section">Section</label>
            <input class="input-with-icon input-section" id="section" type="text" name="section" placeholder="Enter your section" required>

            <button type="submit">Register as Student</button>
        </form>

        <div class="form-footer">
            <p>Already registered? <a href="../sign_in/student_login.php">Student sign in</a></p>
            <p><a href="../index.php">Back to role selection</a></p>
        </div>
    </div>
    <script src="../style/js/script.js" defer></script>
</body>
</html>
