<?php
/**
 * File: admin/login.php
 * Purpose: Secure standalone admin login page with rate limiting
 * Author: AI-Solutions Dev Team | Year: 2025
 */
session_start();

// Security Headers
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("X-XSS-Protection: 1; mode=block");
header("Referrer-Policy: strict-origin-when-cross-origin");

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
}

$loginError   = '';
$lockoutError = '';

// Rate limiting constants
define('MAX_ATTEMPTS',    5);
define('LOCKOUT_SECONDS', 900); // 15 minutes

// Check lockout status
if (isset($_SESSION['lockout_time']) && time() < $_SESSION['lockout_time']) {
    $remaining    = $_SESSION['lockout_time'] - time();
    $mins         = floor($remaining / 60);
    $secs         = $remaining % 60;
    $lockoutError = "Too many failed attempts. Please wait {$mins}m {$secs}s before trying again.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($lockoutError)) {
    require_once '../includes/db.php';

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username)) {
        $loginError = 'Please enter your username.';
    } elseif (empty($password)) {
        $loginError = 'Please enter your password.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, username, email, password_hash FROM admin_users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $username]);
            $row = $stmt->fetch();

            if ($row && password_verify($password, $row['password_hash'])) {
                // Successful login — clear rate limit
                unset($_SESSION['login_attempts'], $_SESSION['lockout_time']);
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username']  = $row['username'];
                $_SESSION['admin_email']     = $row['email'];
                $_SESSION['admin_id']        = $row['id'];
                header('Location: dashboard.php');
                exit();
            } else {
                // Failed attempt — increment counter
                $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
                if ($_SESSION['login_attempts'] >= MAX_ATTEMPTS) {
                    $_SESSION['lockout_time'] = time() + LOCKOUT_SECONDS;
                    $lockoutError = "Too many failed attempts. Please wait 15m 0s before trying again.";
                } else {
                    $remaining  = MAX_ATTEMPTS - $_SESSION['login_attempts'];
                    $loginError = "Invalid username or password. Please try again. ({$remaining} attempt" . ($remaining === 1 ? '' : 's') . " remaining)";
                }
            }
        } catch (PDOException $e) {
            error_log("Admin Login Error: " . $e->getMessage());
            $loginError = 'A system error occurred. Please try again later.';
        }
    }
}

$prefillUsername = htmlspecialchars(trim($_POST['username'] ?? ''));
?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login | AI-Solutions</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300..800;1,9..40,300..800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Admin CSS -->
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-body">

    <div class="login-wrapper">
        <div class="login-card">

            <!-- Card Header -->
            <div class="login-card-header">
                <div class="login-logo-circle">
                    <img src="../images/logo.svg" alt="AI-Solutions" width="48" height="48">
                </div>
                <h1 class="login-card-title">AI-Solutions</h1>
                <p class="login-card-subtitle">Admin Portal</p>
            </div>

            <!-- Card Body -->
            <div class="login-card-body">

                <?php if (!empty($lockoutError)): ?>
                    <div class="alert-lockout" id="lockoutBanner">
                        <i class="fa-solid fa-lock"></i>
                        <div>
                            <strong>Account Temporarily Locked</strong>
                            <p id="lockoutMsg"><?= htmlspecialchars($lockoutError) ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($loginError) && empty($lockoutError)): ?>
                    <div class="alert alert-error" role="alert">
                        <i class="fa-solid fa-triangle-exclamation" style="margin-right:8px"></i>
                        <?= htmlspecialchars($loginError) ?>
                    </div>
                <?php endif; ?>

                <h2 class="login-heading">Welcome Back</h2>
                <p class="login-subheading">Sign in to your administrator account</p>

                <form method="POST" action="login.php" id="loginForm" novalidate>

                    <div class="form-group">
                        <label for="username">
                            <i class="fa-solid fa-user" style="margin-right:6px;opacity:0.6"></i>
                            Username
                        </label>
                        <input
                            type="text"
                            name="username"
                            id="username"
                            class="form-control"
                            placeholder="admin"
                            value="<?= $prefillUsername ?>"
                            autocomplete="username"
                            <?= !empty($lockoutError) ? 'disabled' : '' ?>
                            required
                        >
                        <span class="form-error-msg" id="usernameError"></span>
                    </div>

                    <div class="form-group">
                        <label for="password">
                            <i class="fa-solid fa-key" style="margin-right:6px;opacity:0.6"></i>
                            Password
                        </label>
                        <div class="password-input-wrapper">
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                placeholder="••••••••••••"
                                autocomplete="current-password"
                                <?= !empty($lockoutError) ? 'disabled' : '' ?>
                                required
                            >
                            <button type="button" class="password-toggle" id="togglePassword" aria-label="Toggle password visibility" tabindex="-1">
                                <i class="fa-solid fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                        <span class="form-error-msg" id="passwordError"></span>
                        <div class="forgot-password-link">
                            <a href="forgot-password.php">
                                <i class="fa-solid fa-circle-question" style="margin-right:4px"></i>
                                Forgot your password?
                            </a>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary btn-full-width btn-lg-admin"
                        id="submitBtn"
                        <?= !empty($lockoutError) ? 'disabled' : '' ?>
                    >
                        Sign In &nbsp;<i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>

                <div class="login-divider"><span>or</span></div>

                <a href="register.php" class="btn-outline-register">
                    <i class="fa-solid fa-user-plus" style="margin-right:8px"></i>
                    Create Administrator Account
                </a>

                <p class="login-security-note">
                    <i class="fa-solid fa-shield-halved" style="margin-right:5px;color:var(--accent-teal)"></i>
                    Secure access only. Unauthorised use is strictly prohibited.
                </p>

            </div><!-- /.login-card-body -->
        </div><!-- /.login-card -->
    </div><!-- /.login-wrapper -->

    <script>
    (function () {
        'use strict';

        // ── Password show / hide toggle ──────────────────────────────
        const toggleBtn  = document.getElementById('togglePassword');
        const pwdInput   = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        if (toggleBtn && pwdInput) {
            toggleBtn.addEventListener('click', function () {
                const isPassword = pwdInput.type === 'password';
                pwdInput.type    = isPassword ? 'text' : 'password';
                toggleIcon.className = isPassword ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
            });
        }

        // ── Client-side validation ───────────────────────────────────
        const form         = document.getElementById('loginForm');
        const usernameInput = document.getElementById('username');
        const usernameError = document.getElementById('usernameError');
        const passwordError = document.getElementById('passwordError');

        function showError(el, msg) {
            el.textContent  = msg;
            el.style.display = 'block';
            el.previousElementSibling && el.previousElementSibling.classList
                ? null : null; // noop
        }

        function clearError(el) {
            el.textContent   = '';
            el.style.display = 'none';
        }

        if (form) {
            form.addEventListener('submit', function (e) {
                let valid = true;

                const userVal = usernameInput ? usernameInput.value.trim() : '';
                const pwdVal  = pwdInput ? pwdInput.value : '';

                clearError(usernameError);
                clearError(passwordError);

                if (!userVal) {
                    showError(usernameError, 'Username is required.');
                    valid = false;
                }

                if (!pwdVal) {
                    showError(passwordError, 'Password is required.');
                    valid = false;
                }

                if (!valid) {
                    e.preventDefault();
                }
            });
        }

        // ── Live lockout countdown ───────────────────────────────────
        const lockoutMsg = document.getElementById('lockoutMsg');
        if (lockoutMsg) {
            const match = lockoutMsg.textContent.match(/(\d+)m (\d+)s/);
            if (match) {
                let totalSecs = parseInt(match[1]) * 60 + parseInt(match[2]);
                const timer = setInterval(function () {
                    totalSecs--;
                    if (totalSecs <= 0) {
                        clearInterval(timer);
                        location.reload();
                        return;
                    }
                    const m = Math.floor(totalSecs / 60);
                    const s = totalSecs % 60;
                    lockoutMsg.textContent = lockoutMsg.textContent.replace(
                        /\d+m \d+s/,
                        m + 'm ' + s + 's'
                    );
                }, 1000);
            }
        }
    })();
    </script>

</body>
</html>
