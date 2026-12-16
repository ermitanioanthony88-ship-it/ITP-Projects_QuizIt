<?php
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    unset($_SESSION['field_messages'], $_SESSION['form_values']);

    $firstName = trim($_POST['first_name'] ?? '');
    $middleName = trim($_POST['middle_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $prefix = trim($_POST['prefix'] ?? '');
    $name = trim(preg_replace('/\s+/', ' ', $firstName . ' ' . $middleName . ' ' . $lastName));
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $role = 'student';
    $studentId = trim($_POST['student_id'] ?? '');
    $section = trim($_POST['section'] ?? '');
    $formValues = [
        'first_name' => $firstName,
        'middle_name' => $middleName,
        'last_name' => $lastName,
        'prefix' => $prefix,
        'student_id' => $studentId,
        'section' => $section,
        'email' => $email
    ];

    $errorField = '';
    $error = $firstName === '' || $lastName === ''
        ? 'Please enter both your first and last name.'
        : validateRegistration($name, $email, $password, $confirmPassword, $role);

    if ($error !== '') {
        if ($firstName === '') {
            $errorField = 'first_name';
        } elseif ($lastName === '') {
            $errorField = 'last_name';
        } elseif ($email === '' || $error === 'Please enter a valid email address.') {
            $errorField = 'email';
        } elseif ($password === '' || $error === 'Password must be at least 6 characters.') {
            $errorField = 'password';
        } elseif ($confirmPassword === '' || $error === 'Passwords do not match.') {
            $errorField = 'confirm_password';
        }
    }

    if ($error === '' && !in_array($prefix, ['None', 'Jr.', 'I', 'II', 'III'], true)) {
        $error = 'Please choose a suffix.';
        $errorField = 'prefix';
    }

    if ($error === '' && $studentId === '') {
        $error = 'Please enter your student ID.';
        $errorField = 'student_id';
    }

    if ($error === '' && $section === '') {
        $error = 'Please enter your section.';
        $errorField = 'section';
    }

    if ($error !== '') {
        setFormValues($formValues, $errorField);
        if ($errorField !== '') {
            setFieldMessage($errorField, $error);
        } else {
            setMessage('error', $error);
        }
    } elseif (findAccount($email) !== null) {
        setFormValues($formValues, 'email');
        setFieldMessage('email', 'That email is already registered.');
    } else {
        $account = [
            'id' => uniqid('user_'),
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
            'section' => $section,
            'prefix' => $prefix,
            'middle_name' => $middleName,
            'student_id' => $studentId
        ];

        if (saveAccount($account)) {
            setMessage('success', 'Student account created. You can now sign in.');
            header('Location: ../sign_in/student_login.php');
            exit;
        }
        setFormValues($formValues);
        setMessage('error', 'Could not save the student account.');
    }

    header('Location: student_register.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Registration | QuizIt</title>
    <link rel="stylesheet" href="../style/css/style.css?v=20261223">
</head>
<body class="auth-page">
    <div class="container form-container">
        <a class="brand auth-brand" href="../index.php">
            <span class="brand-mark"><img src="../assets/quizit-logo.webp" alt=""></span>
            <span>QuizIt</span>
        </a>
        <p class="eyebrow">Student account</p>
        <h1>Student Registration</h1>
        <p class="subtitle">Join your class and take quizzes shared by your teacher.</p>
        <?php include __DIR__ . '/../includes/message.php'; ?>

        <form method="POST">
            <div class="name-fields student-name-fields">
                <div class="name-field">
                    <label for="first_name">First Name</label>
                    <input class="input-with-icon input-person" id="first_name" type="text" name="first_name" autocomplete="given-name" placeholder="First name" value="<?= formValue('first_name') ?>" required>
                    <?= renderFieldMessage('first_name') ?>
                </div>
                <div class="name-field">
                    <label for="middle_name">Middle Name <span class="field-optional">(optional)</span></label>
                    <input class="input-with-icon input-person" id="middle_name" type="text" name="middle_name" autocomplete="additional-name" placeholder="Middle name" value="<?= formValue('middle_name') ?>">
                </div>
                <div class="name-field">
                    <label for="last_name">Last Name</label>
                    <input class="input-with-icon input-person" id="last_name" type="text" name="last_name" autocomplete="family-name" placeholder="Last name" value="<?= formValue('last_name') ?>" required>
                    <?= renderFieldMessage('last_name') ?>
                </div>
                <div class="name-field">
                    <label id="prefix-label" for="prefix">Suffix</label>
                    <div class="custom-prefix-select" data-prefix-select>
                        <select class="input-with-icon input-prefix prefix-select" id="prefix" name="prefix" required>
                            <option value="" <?= formValue('prefix') === '' ? 'selected' : '' ?> hidden>Choose suffix</option>
                            <option value="None" <?= formValue('prefix') === 'None' ? 'selected' : '' ?>>None</option>
                            <option value="Jr." <?= formValue('prefix') === 'Jr.' ? 'selected' : '' ?>>Jr.</option>
                            <option value="I" <?= formValue('prefix') === 'I' ? 'selected' : '' ?>>I</option>
                            <option value="II" <?= formValue('prefix') === 'II' ? 'selected' : '' ?>>II</option>
                            <option value="III" <?= formValue('prefix') === 'III' ? 'selected' : '' ?>>III</option>
                        </select>
                        <button class="input-prefix prefix-select-trigger" id="prefix-trigger" type="button" role="combobox" data-prefix-trigger aria-haspopup="listbox" aria-expanded="false" aria-required="true" aria-controls="prefix-listbox" aria-labelledby="prefix-label prefix-value" data-placeholder="true" hidden>
                            <span id="prefix-value" data-prefix-value>Choose suffix</span>
                        </button>
                        <div class="prefix-select-listbox" id="prefix-listbox" role="listbox" aria-labelledby="prefix-label" hidden></div>
                        <span class="prefix-select-error" id="prefix-error" role="alert" hidden>Please choose a suffix.</span>
                    </div>
                    <?= renderFieldMessage('prefix') ?>
                </div>
            </div>

            <div class="student-profile-fields">
                <div>
                    <label for="student_id">Student ID</label>
                    <input class="input-with-icon input-student-id" id="student_id" type="text" name="student_id" autocomplete="off" placeholder="Student ID" value="<?= formValue('student_id') ?>" required>
                    <?= renderFieldMessage('student_id') ?>
                </div>
                <div>
                    <label for="section">Section</label>
                    <input class="input-with-icon input-section" id="section" type="text" name="section" placeholder="Enter your section" value="<?= formValue('section') ?>" required>
                    <?= renderFieldMessage('section') ?>
                </div>
            </div>

            <h2 class="form-section-heading">Account Credentials</h2>

            <label for="email">Email</label>
            <input class="input-with-icon input-email" id="email" type="email" name="email" placeholder="Enter your email address" value="<?= formValue('email') ?>" required>
            <?= renderFieldMessage('email') ?>

            <label for="password">Password</label>
            <div class="password-field">
                <input class="input-with-icon input-password" id="password" type="password" name="password" placeholder="Enter your password" required>
                <button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false"></button>
            </div>
            <?= renderFieldMessage('password') ?>

            <label for="confirm_password">Confirm Password</label>
            <div class="password-field">
                <input class="input-with-icon input-password" id="confirm_password" type="password" name="confirm_password" placeholder="Confirm your password" required>
                <button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false"></button>
            </div>
            <?= renderFieldMessage('confirm_password') ?>

            <button type="submit">Register as Student</button>
        </form>
        <?php clearFormValues(); ?>

        <div class="form-footer">
            <p>Already registered? <a href="../sign_in/student_login.php">Student sign in</a></p>
            <p><a href="../index.php">Back to role selection</a></p>
        </div>
    </div>
    <script src="../style/js/script.js?v=20261238" defer></script>
</body>
</html>
