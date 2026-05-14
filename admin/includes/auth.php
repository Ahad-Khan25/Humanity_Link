<?php
// admin/includes/auth.php
// Include at the top of every protected admin page
require_once dirname(__DIR__, 2) . '/config/admin.php';

session_name(ADMIN_SESSION_NAME);
session_start();

// Check login
if (empty($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: /humanity_link/admin/login.php?reason=unauthorized');
    exit;
}

// Session expiry check
if (!empty($_SESSION['admin_last_active']) &&
    (time() - $_SESSION['admin_last_active']) > ADMIN_SESSION_EXPIRY) {
    session_unset();
    session_destroy();
    header('Location: /humanity_link/admin/login.php?reason=expired');
    exit;
}

// Refresh last active timestamp
$_SESSION['admin_last_active'] = time();