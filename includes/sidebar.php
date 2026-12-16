<?php
    $currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="app-sidebar">
    <a class="brand sidebar-brand" href="dashboard.php">
        <span class="brand-mark"><img src="../assets/quizit-logo.webp" alt=""></span>
        <span>QuizIt</span>
    </a>

    <p class="sidebar-label"><?= $_SESSION['role'] === 'teacher' ? 'Teacher workspace' : 'Student workspace' ?></p>

    <input class="sidebar-toggle-input" type="checkbox" id="sidebar-navigation-toggle" aria-label="Toggle navigation menu">
    <label class="sidebar-toggle" for="sidebar-navigation-toggle">Menu</label>

    <nav class="sidebar-nav" aria-label="Main navigation">
        <?php if ($_SESSION['role'] === 'teacher'): ?>
            <a class="sidebar-link" href="dashboard.php"<?= $currentPage === 'dashboard.php' ? ' aria-current="page"' : '' ?>>
                <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="8" height="8" rx="1.5"></rect><rect x="13" y="3" width="8" height="8" rx="1.5"></rect><rect x="3" y="13" width="8" height="8" rx="1.5"></rect><rect x="13" y="13" width="8" height="8" rx="1.5"></rect></svg></span>
                Dashboard
            </a>
            <a class="sidebar-link" href="create_quiz.php"<?= $currentPage === 'create_quiz.php' ? ' aria-current="page"' : '' ?>>
                <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"></path></svg></span>
                Create a Quiz
            </a>
            <a class="sidebar-link" href="manage_quiz.php"<?= in_array($currentPage, ['manage_quiz.php', 'encode_questions.php', 'preview_quiz.php'], true) ? ' aria-current="page"' : '' ?>>
                <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 4h14v16H5zM8 8h8M8 12h8M8 16h5"></path></svg></span>
                My Quizzes
            </a>
            <a class="sidebar-link" href="view_results.php"<?= in_array($currentPage, ['view_results.php', 'view_result.php'], true) ? ' aria-current="page"' : '' ?>>
                <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 19V5M4 19h16M8 15v-4M13 15V7M18 15v-6"></path></svg></span>
                Results
            </a>
        <?php else: ?>
            <a class="sidebar-link" href="dashboard.php"<?= in_array($currentPage, ['dashboard.php', 'quiz_results.php'], true) ? ' aria-current="page"' : '' ?>>
                <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="8" height="8" rx="1.5"></rect><rect x="13" y="3" width="8" height="8" rx="1.5"></rect><rect x="3" y="13" width="8" height="8" rx="1.5"></rect><rect x="13" y="13" width="8" height="8" rx="1.5"></rect></svg></span>
                Dashboard
            </a>
            <a class="sidebar-link" href="enter_quiz_id.php"<?= in_array($currentPage, ['enter_quiz_id.php', 'take_quiz.php'], true) ? ' aria-current="page"' : '' ?>>
                <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"></rect><circle cx="8" cy="12" r="2"></circle><path d="M12 10h5M12 14h5"></path></svg></span>
                Enter Quiz ID
            </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <a class="sidebar-link" href="../sign_in/logout.php">
            <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5M15 12H3M21 19V5"></path></svg></span>
            Logout
        </a>
    </div>
</aside>
<script src="../style/js/script.js?v=20261240" defer></script>
