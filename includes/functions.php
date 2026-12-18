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

    function setFieldMessage($field, $message) {
        $_SESSION['field_messages'][$field] = $message;
    }

    function setFormValues($values, $invalidField = '') {
        if ($invalidField !== '') {
            unset($values[$invalidField]);
        }

        $_SESSION['form_values'] = $values;
    }

    function formValue($field) {
        $value = $_SESSION['form_values'][$field] ?? '';

        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    function clearFormValues() {
        unset($_SESSION['form_values']);
    }

    function renderFieldMessage($field) {
        if (!isset($_SESSION['field_messages'][$field])) {
            return '';
        }

        $message = $_SESSION['field_messages'][$field];
        unset($_SESSION['field_messages'][$field]);
        if ($_SESSION['field_messages'] === []) {
            unset($_SESSION['field_messages']);
        }

        return '<p class="field-message" role="alert">' .
            htmlspecialchars($message, ENT_QUOTES, 'UTF-8') .
            '</p>';
    }

    function requireLogin($role = "") {
        if (!isset($_SESSION['user_id'])) {
            setMessage('error', 'Please sign in first.');
            $loginPage = $role === 'student' ? '../sign_in/student_login.php' : ($role === 'teacher' ? '../sign_in/teacher_login.php' : '../index.php');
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

    // Saves the account to JSON and CSV
    function saveAccount($account) {
        $accounts = loadJson('accounts.json');
        $accounts[] = $account;

        if (!saveJson('accounts.json', $accounts)) {
            return false;
        }

        $csvFileName = $account['role'] === 'teacher' ? 'teacher_accounts.csv' : 'student_accounts.csv';
        $csvPath = CSV_FOLDER . $csvFileName;
        $isNewFile = !file_exists($csvPath) || filesize($csvPath) === 0;
        $headers = ['id', 'name', 'email', 'role', 'section', 'created_at'];
        $profileFields = [
            'teacher' => ['teacher_id', 'institution', 'department', 'subject', 'middle_name', 'suffix'],
            'student' => ['prefix', 'middle_name', 'student_id', 'grade_level']
        ];
        $accountFields = $profileFields[$account['role']] ?? [];

        $headers = array_merge($headers, $accountFields);

        $file = fopen($csvPath, 'c+');
        if ($file === false) {
            return false;
        }

        if (!flock($file, LOCK_EX)) {
            fclose($file);
            return false;
        }

        if ($isNewFile) {
            if (fputcsv($file, $headers) === false) {
                flock($file, LOCK_UN);
                fclose($file);
                return false;
            }
        } elseif ($accountFields !== []) {
            rewind($file);
            $existingHeaders = fgetcsv($file);

            if (!is_array($existingHeaders)) {
                flock($file, LOCK_UN);
                fclose($file);
                return false;
            }

            $columnsToAdd = array_values(array_diff($accountFields, $existingHeaders));
            if ($columnsToAdd !== []) {
                $existingRows = [];
                while (($row = fgetcsv($file)) !== false) {
                    if (count($row) !== count($existingHeaders)) {
                        flock($file, LOCK_UN);
                        fclose($file);
                        return false;
                    }
                    $existingRows[] = array_combine($existingHeaders, $row);
                }

                $headers = array_merge($existingHeaders, $columnsToAdd);
                if (!ftruncate($file, 0)) {
                    flock($file, LOCK_UN);
                    fclose($file);
                    return false;
                }
                rewind($file);
                if (fputcsv($file, $headers) === false) {
                    flock($file, LOCK_UN);
                    fclose($file);
                    return false;
                }

                foreach ($existingRows as $existingRow) {
                    $migratedRow = [];
                    foreach ($headers as $header) {
                        $migratedRow[] = $existingRow[$header] ?? '';
                    }
                    if (fputcsv($file, $migratedRow) === false) {
                        flock($file, LOCK_UN);
                        fclose($file);
                        return false;
                    }
                }
            }
        }

        $accountRow = [
            'id' => $account['id'],
            'name' => $account['name'],
            'email' => $account['email'],
            'role' => $account['role'],
            'section' => $account['section'],
            'created_at' => date('Y-m-d H:i:s'),
            'teacher_id' => $account['teacher_id'] ?? '',
            'institution' => $account['institution'] ?? '',
            'department' => $account['department'] ?? '',
            'subject' => $account['subject'] ?? '',
            'suffix' => $account['suffix'] ?? '',
            'prefix' => $account['prefix'] ?? '',
            'middle_name' => $account['middle_name'] ?? '',
            'student_id' => $account['student_id'] ?? '',
            'grade_level' => $account['grade_level'] ?? ''
        ];

        $row = [];
        foreach ($headers as $header) {
            $row[] = $accountRow[$header] ?? '';
        }

        if (fseek($file, 0, SEEK_END) !== 0 || fputcsv($file, $row) === false || !fflush($file)) {
            flock($file, LOCK_UN);
            fclose($file);
            return false;
        }

        flock($file, LOCK_UN);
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

    function findPublishedQuiz($publicQuizId) {
        $quizzes = loadJson('quizzes.json');

        foreach ($quizzes as $quiz) {
            if (isQuizPublished($quiz) && getPublicQuizId($quiz) === $publicQuizId) {
                return $quiz;
            }
        }
        return null;
    }

    function isQuizPublished($quiz) {
        return ($quiz['status'] ?? 'published') === 'published';
    }

    function getPublicQuizId($quiz) {
        return $quiz['public_quiz_id'] ?? $quiz['quiz_id'];
    }

    function getQuizQuestions($quizId) {
        $allQuestions = loadJson('questions.json');
        $quizQuestions = [];

        foreach ($allQuestions as $question) {
            if (($question['quiz_id'] ?? '') === $quizId) {
                $quizQuestions[] = $question;
            }
        }
        return $quizQuestions;
    }

    function generateQuizDraftId($quizzes) {
        do {
            $quizId = 'DRAFT-' . strtoupper(substr(bin2hex(random_bytes(8)), 0, 12));
            $exists = false;

            foreach ($quizzes as $quiz) {
                if ($quiz['quiz_id'] === $quizId) {
                    $exists = true;
                    break;
                }
            }
        } while ($exists);

        return $quizId;
    }

    function generatePublicQuizId($quizzes) {
        do {
            $publicQuizId = 'QZ-' . random_int(10000, 99999);
            $exists = false;

            foreach ($quizzes as $quiz) {
                if (getPublicQuizId($quiz) === $publicQuizId) {
                    $exists = true;
                    break;
                }
            }
        } while ($exists);

        return $publicQuizId;
    }

    function updateQuizActivity($quizId, $field) {
        if (!in_array($field, ['edited_at', 'published_at', 'archived_at'], true)) {
            return false;
        }

        $quizzes = loadJson('quizzes.json');
        foreach ($quizzes as $index => $quiz) {
            if ($quiz['quiz_id'] === $quizId) {
                $quizzes[$index][$field] = date('Y-m-d H:i:s');
                return saveJson('quizzes.json', $quizzes);
            }
        }

        return false;
    }

    function validateQuestion($question, $choices, $correctAnswer, $maxChoiceLength) {
        if (trim($question) === '') {
            return 'Enter the question.';
        }
        foreach ($choices as $choice) {
            if (trim($choice) === '') {
                return 'Complete all four choices.';
            }
            if (mb_strlen(trim($choice), 'UTF-8') > $maxChoiceLength) {
                return 'Each choice must be ' . $maxChoiceLength . ' characters or fewer.';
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
        $headers = ['student_name', 'student_id', 'student_email', 'section', 'quiz_id', 'quiz_title', 'score', 'total_questions', 'submitted_at'];

        $file = fopen($path, 'c+');
        if ($file === false || !flock($file, LOCK_EX)) {
            if ($file !== false) {
                fclose($file);
            }
            return false;
        }

        rewind($file);
        $existingHeaders = fgetcsv($file);
        $existingResults = [];

        if (is_array($existingHeaders)) {
            while (($row = fgetcsv($file)) !== false) {
                if (count($row) !== count($existingHeaders)) {
                    flock($file, LOCK_UN);
                    fclose($file);
                    return false;
                }
                $existingResults[] = array_combine($existingHeaders, $row);
            }
        }

        $needsMigration = !is_array($existingHeaders) || array_diff($headers, $existingHeaders) !== [];
        if ($needsMigration) {
            rewind($file);
            if (!ftruncate($file, 0) || fputcsv($file, $headers) === false) {
                flock($file, LOCK_UN);
                fclose($file);
                return false;
            }

            foreach ($existingResults as $existingResult) {
                if (($existingResult['student_id'] ?? '') === '' && ($existingResult['student_email'] ?? '') !== '') {
                    $studentAccount = findAccountByRole($existingResult['student_email'], 'student');
                    $existingResult['student_id'] = $studentAccount['student_id'] ?? '';
                }
                $row = [];
                foreach ($headers as $header) {
                    $row[] = $existingResult[$header] ?? '';
                }
                if (fputcsv($file, $row) === false) {
                    flock($file, LOCK_UN);
                    fclose($file);
                    return false;
                }
            }

            $row = [];
            foreach ($headers as $header) {
                $row[] = $result[$header] ?? '';
            }
        } else {
            if (fseek($file, 0, SEEK_END) !== 0) {
                flock($file, LOCK_UN);
                fclose($file);
                return false;
            }
            $row = [];
            foreach ($existingHeaders as $header) {
                $row[] = $result[$header] ?? '';
            }
        }

        $saved = fputcsv($file, $row) !== false && fflush($file);
        flock($file, LOCK_UN);
        fclose($file);
        return $saved;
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

    function getTeacherQuizIds($teacherId) {
        $quizIds = [];

        foreach (loadJson('quizzes.json') as $quiz) {
            if (($quiz['teacher_id'] ?? '') !== $teacherId || ($quiz['status'] ?? 'published') === 'draft') {
                continue;
            }

            $quizIds[] = getPublicQuizId($quiz);
            $quizIds[] = $quiz['quiz_id'];
        }

        return array_values(array_unique($quizIds));
    }

    function getResultStudentId($result) {
        if (($result['student_id'] ?? '') !== '') {
            return $result['student_id'];
        }

        $studentEmail = $result['student_email'] ?? '';
        if ($studentEmail === '') {
            return '';
        }

        $studentAccount = findAccountByRole($studentEmail, 'student');
        return $studentAccount['student_id'] ?? '';
    }

    function filterTeacherResults($results, $quizIds, $quizIdFilter, $studentFilter, $sectionFilter) {
        $filteredResults = [];

        foreach ($results as $index => $result) {
            if (!in_array($result['quiz_id'] ?? '', $quizIds, true)) {
                continue;
            }

            $quizId = $result['quiz_id'] ?? '';
            $studentName = $result['student_name'] ?? '';
            $studentId = getResultStudentId($result);
            $section = $result['section'] ?? '';

            if ($quizIdFilter !== '' && stripos($quizId, $quizIdFilter) === false) {
                continue;
            }
            if ($studentFilter !== '' && stripos($studentName, $studentFilter) === false && stripos($studentId, $studentFilter) === false) {
                continue;
            }
            if ($sectionFilter !== '' && stripos($section, $sectionFilter) === false) {
                continue;
            }

            $result['student_id'] = $studentId;
            $filteredResults[] = [
                'index' => $index,
                'result' => $result
            ];
        }

        return $filteredResults;
    }

    //As the name suggests, this function deletes a row from the results.csv based on the provided result index and expected result data. 
    //It ensures that the row being deleted matches the expected result to prevent accidental deletions. 
    //This function handles file locking to ensure safe access.
    function deleteResultRow($resultIndex, $expectedResult) {
        $path = CSV_FOLDER . 'results.csv';
        if (!is_int($resultIndex) || $resultIndex < 0 || !is_array($expectedResult) || !file_exists($path)) {
            return false;
        }

        $file = fopen($path, 'c+');
        if ($file === false || !flock($file, LOCK_EX)) {
            if ($file !== false) {
                fclose($file);
            }
            return false;
        }

        rewind($file);
        $headers = fgetcsv($file);
        if (!is_array($headers)) {
            flock($file, LOCK_UN);
            fclose($file);
            return false;
        }

        $rows = [];
        $currentResultIndex = 0;
        $resultFound = false;
        while (($row = fgetcsv($file)) !== false) {
            $isResult = count($row) === count($headers);
            if ($isResult && $currentResultIndex === $resultIndex) {
                if (array_combine($headers, $row) !== $expectedResult) {
                    flock($file, LOCK_UN);
                    fclose($file);
                    return false;
                }
                $resultFound = true;
                $currentResultIndex++;
                continue;
            }
            if ($isResult) {
                $currentResultIndex++;
            }
            $rows[] = $row;
        }

        if (!$resultFound) {
            flock($file, LOCK_UN);
            fclose($file);
            return false;
        }

        rewind($file);
        $saved = ftruncate($file, 0);
        if ($saved) {
            $saved = fputcsv($file, $headers) !== false;
        }
        if ($saved) {
            foreach ($rows as $row) {
                if (fputcsv($file, $row) === false) {
                    $saved = false;
                    break;
                }
            }
        }
        if (!fflush($file)) {
            $saved = false;
        }

        flock($file, LOCK_UN);
        fclose($file);
        return $saved;
    }
?>