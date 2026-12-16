<?php
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    unset($_SESSION['field_messages'], $_SESSION['form_values']);

    $firstName = trim($_POST['first_name'] ?? '');
    $middleName = trim($_POST['middle_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $suffix = trim($_POST['suffix'] ?? '');
    $name = trim(preg_replace('/\s+/', ' ', $firstName . ' ' . $middleName . ' ' . $lastName));
    $teacherId = trim($_POST['teacher_id'] ?? '');
    $institution = trim($_POST['institution'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $role = 'teacher';
    $formValues = [
        'first_name' => $firstName,
        'middle_name' => $middleName,
        'last_name' => $lastName,
        'suffix' => $suffix,
        'teacher_id' => $teacherId,
        'institution' => $institution,
        'department' => $department,
        'subject' => $subject,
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

    if ($error === '' && $institution === '') {
        $error = 'Please enter your school or institution.';
        $errorField = 'institution';
    }

    if ($error === '' && !in_array($suffix, ['None', 'Jr.', 'Sr.', 'I', 'II', 'III'], true)) {
        $error = 'Please choose a suffix.';
        $errorField = 'suffix';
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
            'section' => '',
            'middle_name' => $middleName,
            'suffix' => $suffix,
            'teacher_id' => $teacherId,
            'institution' => $institution,
            'department' => $department,
            'subject' => $subject
        ];

        if (saveAccount($account)) {
            setMessage('success', 'Teacher account created. You can now sign in.');
            header('Location: ../sign_in/teacher_login.php');
            exit;
        }
        setFormValues($formValues);
        setMessage('error', 'Could not save the teacher account.');
    }

    header('Location: teacher_register.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Teacher Registration | QuizIt</title>
    <link rel="stylesheet" href="../style/css/style.css?v=20261223">
</head>
<body class="auth-page">
    <div class="container form-container">
        <a class="brand auth-brand" href="../index.php">
            <span class="brand-mark"><img src="../assets/quizit-logo.webp" alt=""></span>
            <span>QuizIt</span>
        </a>
        <p class="eyebrow">Teacher account</p>
        <h1>Teacher Registration</h1>
        <p class="subtitle">Create an account to build and share classroom quizzes.</p>
        <?php include __DIR__ . '/../includes/message.php'; ?>

        <form method="POST">
            <div class="name-fields teacher-name-fields">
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
                    <label id="suffix-label" for="suffix">Suffix</label>
                    <div class="custom-prefix-select" data-prefix-select>
                        <select class="input-with-icon input-prefix prefix-select" id="suffix" name="suffix" required>
                            <option value="" <?= formValue('suffix') === '' ? 'selected' : '' ?> hidden>Choose suffix</option>
                            <option value="None" <?= formValue('suffix') === 'None' ? 'selected' : '' ?>>None</option>
                            <option value="Jr." <?= formValue('suffix') === 'Jr.' ? 'selected' : '' ?>>Jr.</option>
                            <option value="Sr." <?= formValue('suffix') === 'Sr.' ? 'selected' : '' ?>>Sr.</option>
                            <option value="I" <?= formValue('suffix') === 'I' ? 'selected' : '' ?>>I</option>
                            <option value="II" <?= formValue('suffix') === 'II' ? 'selected' : '' ?>>II</option>
                            <option value="III" <?= formValue('suffix') === 'III' ? 'selected' : '' ?>>III</option>
                        </select>
                        <button class="input-prefix prefix-select-trigger" id="suffix-trigger" type="button" role="combobox" data-prefix-trigger aria-haspopup="listbox" aria-expanded="false" aria-required="true" aria-controls="suffix-listbox" aria-labelledby="suffix-label suffix-value" data-placeholder="true" hidden>
                            <span id="suffix-value" data-prefix-value>Choose suffix</span>
                        </button>
                        <div class="prefix-select-listbox" id="suffix-listbox" role="listbox" aria-labelledby="suffix-label" hidden></div>
                        <span class="prefix-select-error" id="suffix-error" role="alert" hidden>Please choose a suffix.</span>
                    </div>
                    <?= renderFieldMessage('suffix') ?>
                </div>
            </div>

            <div class="teacher-profile-fields">
                <div>
                    <label for="teacher_id">Teacher ID <span class="field-optional">(optional)</span></label>
                    <input class="input-with-icon input-teacher-id" id="teacher_id" type="text" name="teacher_id" autocomplete="off" placeholder="Teacher ID" value="<?= formValue('teacher_id') ?>">
                </div>
                <div>
                    <label for="institution">School or Institution</label>
                    <input class="input-with-icon input-institution" id="institution" type="text" name="institution" autocomplete="organization" placeholder="School or institution" value="<?= formValue('institution') ?>" required>
                    <?= renderFieldMessage('institution') ?>
                </div>
                <div>
                    <label for="department">Department <span class="field-optional">(optional)</span></label>
                    <input class="input-with-icon input-department" id="department" type="text" name="department" placeholder="Department" value="<?= formValue('department') ?>">
                </div>
                <div>
                    <label for="subject">Subject / Specialization <span class="field-optional">(optional)</span></label>
                    <input class="input-with-icon input-subject" id="subject" type="text" name="subject" placeholder="Subject or specialization" value="<?= formValue('subject') ?>">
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

            <button type="submit">Register as Teacher</button>
        </form>
        <?php clearFormValues(); ?>

        <div class="form-footer">
            <p>Already registered? <a href="../sign_in/teacher_login.php">Teacher sign in</a></p>
            <p><a href="../index.php">Back to role selection</a></p>
        </div>
    </div>
    <script src="../style/js/script.js?v=20261238" defer></script>
</body>
</html>
