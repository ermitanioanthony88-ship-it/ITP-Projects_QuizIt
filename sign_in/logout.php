<?php
    require_once __DIR__ . '/../includes/session.php';
    $_SESSION = [];
    session_destroy();
    session_start();
    $_SESSION['success'] = 'You have signed out.';
    header('Location: ../index.php');
    exit;
?>