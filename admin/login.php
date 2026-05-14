<?php
// admin/login.php
require_once dirname(__DIR__) . '/config/admin.php';

session_name(ADMIN_SESSION_NAME);
session_start();

// Already logged in → redirect to dashboard
if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: /humanity_link/admin/index.php');
    exit;
}

$error  = '';
$reason = $_GET['reason'] ?? '';

// Handle login submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF basic check
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    // Rate limiting via session (max 5 attempts)
    $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0);
    $_SESSION['login_last_attempt'] = $_SESSION['login_last_attempt'] ?? 0;

    // Lockout: 5 failed attempts → 10 min wait
    if ($_SESSION['login_attempts'] >= 5) {
        $wait = 600 - (time() - $_SESSION['login_last_attempt']);
        if ($wait > 0) {
            $error = "Too many failed attempts. Please wait " . ceil($wait/60) . " minute(s).";
        } else {
            $_SESSION['login_attempts'] = 0;
        }
    }

    if (empty($error)) {
        if (empty($email) || empty($password)) {
            $error = 'Please enter your email and password.';
        } elseif (
            strtolower($email) === strtolower(ADMIN_EMAIL) &&
            password_verify($password, ADMIN_PASSWORD_HASH)
        ) {
            // Successful login
            session_regenerate_id(true);
            $_SESSION['admin_logged_in']   = true;
            $_SESSION['admin_last_active'] = time();
            $_SESSION['login_attempts']    = 0;
            header('Location: /humanity_link/admin/index.php');
            exit;
        } else {
            $_SESSION['login_attempts']++;
            $_SESSION['login_last_attempt'] = time();
            $error = 'Invalid email or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | HopeForward</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/humanity_link/assets/css/admin.css">
</head>
<body>
<div class="login-page">
    <div class="login-card">

        <!-- Logo -->
        <div class="login-logo">
            <div class="login-logo-icon"><i class="bi bi-heart-fill"></i></div>
            <div class="login-logo-text">Hope<strong>Forward</strong></div>
        </div>

        <h1 class="login-title">Welcome Back</h1>
        <p class="login-subtitle">Sign in to access the admin dashboard.</p>

        <!-- Session reason messages -->
        <?php if ($reason === 'expired'): ?>
        <div class="admin-alert alert-warning mb-4">
            <i class="bi bi-clock-fill"></i>
            <span>Your session expired. Please sign in again.</span>
        </div>
        <?php elseif ($reason === 'unauthorized'): ?>
        <div class="admin-alert alert-error mb-4">
            <i class="bi bi-shield-exclamation"></i>
            <span>You must be logged in to access that page.</span>
        </div>
        <?php endif; ?>

        <!-- Error -->
        <?php if ($error): ?>
        <div class="admin-alert alert-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" id="loginForm">
            <div style="margin-bottom:1.25rem;">
                <label class="admin-label" for="email">Email Address</label>
                <div style="position:relative;">
                    <input type="email"
                           id="email"
                           name="email"
                           class="admin-input"
                           placeholder="admin@hopeforward.org"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           required
                           autocomplete="email"
                           style="padding-left:2.5rem;">
                    <i class="bi bi-envelope-fill" style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.85rem;"></i>
                </div>
            </div>

            <div style="margin-bottom:1.5rem;">
                <label class="admin-label" for="password">Password</label>
                <div style="position:relative;">
                    <input type="password"
                           id="password"
                           name="password"
                           class="admin-input"
                           placeholder="Enter your password"
                           required
                           autocomplete="current-password"
                           style="padding-left:2.5rem;padding-right:2.75rem;">
                    <i class="bi bi-lock-fill" style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.85rem;"></i>
                    <button type="button" onclick="togglePassword()" style="position:absolute;right:.85rem;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;padding:0;">
                        <i class="bi bi-eye-fill" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-primary-admin w-100" style="width:100%;justify-content:center;padding:.8rem;">
                <i class="bi bi-box-arrow-in-right"></i> Sign In to Dashboard
            </button>
        </form>

        <div style="margin-top:1.5rem;padding-top:1.5rem;border-top:1px solid var(--border);text-align:center;">
            <a href="/humanity_link/index.php" style="font-size:.82rem;color:var(--text-muted);display:inline-flex;align-items:center;gap:.4rem;transition:var(--transition);">
                <i class="bi bi-arrow-left"></i> Back to Website
            </a>
        </div>

        <!-- Default credentials hint (remove in production) -->
        <div style="margin-top:1rem;padding:.75rem;background:var(--amber-lt);border-radius:var(--radius-sm);border:1px solid rgba(217,119,6,.2);">
            <p style="font-size:.75rem;color:var(--amber);margin:0;text-align:center;">
                <i class="bi bi-info-circle-fill me-1"></i>
                Default: <strong>admin@hopeforward.org</strong> / <strong>HopeForward@2024</strong>
            </p>
        </div>

    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash-fill';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye-fill';
    }
}
</script>
</body>
</html>