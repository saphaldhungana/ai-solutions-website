<?php
/**
 * File: admin/register.php
 * Purpose: Secure standalone admin registration page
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

$errors  = [];
$success = '';

// Preserve field values on error (never preserve passwords)
$formData = [
    'full_name' => '',
    'username'  => '',
    'email'     => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../includes/db.php';

    // Sanitise inputs — htmlspecialchars for display, raw trim for validation/DB
    $full_name        = trim($_POST['full_name']        ?? '');
    $username         = trim($_POST['username']         ?? '');
    $email            = trim($_POST['email']            ?? '');
    $password         = $_POST['password']              ?? '';
    $confirm_password = $_POST['confirm_password']      ?? '';

    // Preserve values for re-fill (escaped for HTML output)
    $formData['full_name'] = htmlspecialchars($full_name);
    $formData['username']  = htmlspecialchars($username);
    $formData['email']     = htmlspecialchars($email);

    // ── Validation ──────────────────────────────────────────────────

    if (strlen($full_name) < 2) {
        $errors['full_name'] = 'Full name must be at least 2 characters.';
    }

    if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
        $errors['username'] = 'Username must be 3–50 characters and contain only letters, numbers, or underscores.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    $pwdErrors = [];
    if (strlen($password) < 8)                          $pwdErrors[] = 'at least 8 characters';
    if (!preg_match('/[A-Z]/', $password))               $pwdErrors[] = 'one uppercase letter';
    if (!preg_match('/[a-z]/', $password))               $pwdErrors[] = 'one lowercase letter';
    if (!preg_match('/[0-9]/', $password))               $pwdErrors[] = 'one number';
    if (!preg_match('/[^a-zA-Z0-9]/', $password))        $pwdErrors[] = 'one special character';

    if (!empty($pwdErrors)) {
        $errors['password'] = 'Password must include: ' . implode(', ', $pwdErrors) . '.';
    }

    if ($password !== $confirm_password) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    // Database uniqueness checks (only if no field errors yet)
    if (empty($errors['username'])) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM admin_users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                $errors['username'] = 'This username is already taken.';
            }
        } catch (PDOException $e) {
            error_log("Register username check error: " . $e->getMessage());
        }
    }

    if (empty($errors['email']) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM admin_users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors['email'] = 'An account with this email already exists.';
            }
        } catch (PDOException $e) {
            error_log("Register email check error: " . $e->getMessage());
        }
    }

    // ── Insert if valid ──────────────────────────────────────────────
    if (empty($errors)) {
        try {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO admin_users (username, email, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hash]);
            $success = 'Administrator account created successfully. You can now sign in.';
            // Clear form values on success
            $formData = ['full_name' => '', 'username' => '', 'email' => ''];
        } catch (PDOException $e) {
            $errCode = $e->getCode(); // SQLSTATE
            $errMsg  = $e->getMessage();
            error_log("Register insert error [{$errCode}]: {$errMsg}");

            // SQLSTATE 42S22 = Unknown column — email column not yet added
            if ($errCode === '42S22' || strpos($errMsg, 'email') !== false) {
                $errors['general'] = 'Database schema is outdated. Please run the SQL upgrade in sql/setup.sql (ALTER TABLE admin_users ADD COLUMN email ...) via phpMyAdmin, then try again.';
            // SQLSTATE 23000 = Duplicate entry (unique constraint)
            } elseif ($errCode === '23000') {
                if (strpos($errMsg, 'email') !== false) {
                    $errors['email'] = 'An account with this email already exists.';
                } else {
                    $errors['username'] = 'This username is already taken.';
                }
            } else {
                $errors['general'] = 'Registration failed. Please try again. (Code: ' . htmlspecialchars($errCode) . ')';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Create Admin Account | AI-Solutions</title>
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

    <div class="login-wrapper" style="max-width:500px">
        <div class="login-card">

            <!-- Card Header -->
            <div class="login-card-header">
                <div class="login-logo-circle">
                    <span>🤖</span>
                </div>
                <h1 class="login-card-title">AI-Solutions</h1>
                <p class="login-card-subtitle">Admin Portal</p>
            </div>

            <!-- Card Body -->
            <div class="login-card-body">

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success" role="alert">
                        <i class="fa-solid fa-circle-check" style="margin-right:8px"></i>
                        <?= htmlspecialchars($success) ?>
                        <br><a href="login.php" style="color:inherit;text-decoration:underline;font-weight:700;display:inline-block;margin-top:6px">Sign In Now &rarr;</a>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors['general'])): ?>
                    <div class="alert alert-error" role="alert">
                        <i class="fa-solid fa-triangle-exclamation" style="margin-right:8px"></i>
                        <?= htmlspecialchars($errors['general']) ?>
                    </div>
                <?php endif; ?>

                <h2 class="login-heading">Create Account</h2>
                <p class="login-subheading">Register a new administrator account</p>

                <form method="POST" action="register.php" id="registerForm" novalidate>

                    <!-- Full Name -->
                    <div class="form-group">
                        <label for="full_name">
                            <i class="fa-solid fa-id-card" style="margin-right:6px;opacity:0.6"></i>
                            Full Name
                        </label>
                        <input
                            type="text"
                            name="full_name"
                            id="full_name"
                            class="form-control <?= isset($errors['full_name']) ? 'error' : '' ?>"
                            placeholder="e.g. John Smith"
                            value="<?= htmlspecialchars($formData['full_name']) ?>"
                            autocomplete="name"
                            required
                        >
                        <?php if (isset($errors['full_name'])): ?>
                            <span class="form-error-msg" style="display:block"><?= htmlspecialchars($errors['full_name']) ?></span>
                        <?php else: ?>
                            <span class="form-error-msg" id="fullNameError"></span>
                        <?php endif; ?>
                    </div>

                    <!-- Username -->
                    <div class="form-group">
                        <label for="username">
                            <i class="fa-solid fa-at" style="margin-right:6px;opacity:0.6"></i>
                            Username
                        </label>
                        <input
                            type="text"
                            name="username"
                            id="username"
                            class="form-control <?= isset($errors['username']) ? 'error' : '' ?>"
                            placeholder="e.g. john_admin"
                            value="<?= htmlspecialchars($formData['username']) ?>"
                            pattern="^[a-zA-Z0-9_]{3,50}$"
                            autocomplete="username"
                            required
                        >
                        <?php if (isset($errors['username'])): ?>
                            <span class="form-error-msg" style="display:block"><?= htmlspecialchars($errors['username']) ?></span>
                        <?php else: ?>
                            <span class="form-error-msg" id="usernameError"></span>
                        <?php endif; ?>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="reg_email">
                            <i class="fa-solid fa-envelope" style="margin-right:6px;opacity:0.6"></i>
                            Email Address
                        </label>
                        <input
                            type="email"
                            name="email"
                            id="reg_email"
                            class="form-control <?= isset($errors['email']) ? 'error' : '' ?>"
                            placeholder="admin@ai-solutions.co.uk"
                            value="<?= htmlspecialchars($formData['email']) ?>"
                            autocomplete="email"
                            required
                        >
                        <?php if (isset($errors['email'])): ?>
                            <span class="form-error-msg" style="display:block"><?= htmlspecialchars($errors['email']) ?></span>
                        <?php else: ?>
                            <span class="form-error-msg" id="emailRegError"></span>
                        <?php endif; ?>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="reg_password">
                            <i class="fa-solid fa-lock" style="margin-right:6px;opacity:0.6"></i>
                            Password
                        </label>
                        <div class="password-input-wrapper">
                            <input
                                type="password"
                                name="password"
                                id="reg_password"
                                class="form-control <?= isset($errors['password']) ? 'error' : '' ?>"
                                placeholder="Min. 8 characters"
                                autocomplete="new-password"
                                required
                            >
                            <button type="button" class="password-toggle" id="toggleRegPassword" aria-label="Toggle password visibility" tabindex="-1">
                                <i class="fa-solid fa-eye" id="toggleRegIcon"></i>
                            </button>
                        </div>
                        <?php if (isset($errors['password'])): ?>
                            <span class="form-error-msg" style="display:block"><?= htmlspecialchars($errors['password']) ?></span>
                        <?php else: ?>
                            <span class="form-error-msg" id="passwordRegError"></span>
                        <?php endif; ?>
                        <!-- Strength meter -->
                        <div class="password-strength-bar" aria-hidden="true">
                            <div class="strength-fill" id="strengthFill"></div>
                        </div>
                        <small id="strengthLabel" class="strength-label-text"></small>
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label for="confirm_password">
                            <i class="fa-solid fa-lock-open" style="margin-right:6px;opacity:0.6"></i>
                            Confirm Password
                        </label>
                        <div class="password-input-wrapper">
                            <input
                                type="password"
                                name="confirm_password"
                                id="confirm_password"
                                class="form-control <?= isset($errors['confirm_password']) ? 'error' : '' ?>"
                                placeholder="Repeat your password"
                                autocomplete="new-password"
                                required
                            >
                            <button type="button" class="password-toggle" id="toggleConfirmPassword" aria-label="Toggle confirm password visibility" tabindex="-1">
                                <i class="fa-solid fa-eye" id="toggleConfirmIcon"></i>
                            </button>
                        </div>
                        <?php if (isset($errors['confirm_password'])): ?>
                            <span class="form-error-msg" style="display:block"><?= htmlspecialchars($errors['confirm_password']) ?></span>
                        <?php else: ?>
                            <span class="form-error-msg" id="confirmError"></span>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full-width btn-lg-admin" id="regSubmitBtn">
                        Create Account &nbsp;<i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>

                <div class="login-divider"><span>or</span></div>

                <a href="login.php" class="btn-outline-register">
                    <i class="fa-solid fa-right-to-bracket" style="margin-right:8px"></i>
                    Already have an account? Sign In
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

        // ── Password show/hide toggles ───────────────────────────────
        function makeToggle(btnId, inputId, iconId) {
            var btn   = document.getElementById(btnId);
            var input = document.getElementById(inputId);
            var icon  = document.getElementById(iconId);
            if (btn && input && icon) {
                btn.addEventListener('click', function () {
                    var isPwd  = input.type === 'password';
                    input.type = isPwd ? 'text' : 'password';
                    icon.className = isPwd ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
                });
            }
        }

        makeToggle('toggleRegPassword',     'reg_password',      'toggleRegIcon');
        makeToggle('toggleConfirmPassword', 'confirm_password',   'toggleConfirmIcon');

        // ── Password strength checker ────────────────────────────────
        var pwdInput     = document.getElementById('reg_password');
        var strengthFill = document.getElementById('strengthFill');
        var strengthLbl  = document.getElementById('strengthLabel');

        function checkStrength(val) {
            var score = 0;
            if (val.length >= 8)                    score++;
            if (/[A-Z]/.test(val))                  score++;
            if (/[a-z]/.test(val))                  score++;
            if (/[0-9]/.test(val))                  score++;
            if (/[^a-zA-Z0-9]/.test(val))           score++;
            return score;
        }

        if (pwdInput && strengthFill && strengthLbl) {
            pwdInput.addEventListener('input', function () {
                var val   = this.value;
                var score = checkStrength(val);

                strengthFill.className = 'strength-fill';
                if (val.length === 0) {
                    strengthFill.style.width = '0%';
                    strengthLbl.textContent  = '';
                    return;
                }
                if (score <= 2) {
                    strengthFill.classList.add('strength-weak');
                    strengthLbl.textContent = 'Weak';
                    strengthLbl.style.color = '#EF4444';
                } else if (score <= 3) {
                    strengthFill.classList.add('strength-fair');
                    strengthLbl.textContent = 'Fair';
                    strengthLbl.style.color = '#F59E0B';
                } else {
                    strengthFill.classList.add('strength-strong');
                    strengthLbl.textContent = 'Strong';
                    strengthLbl.style.color = '#10B981';
                }
            });
        }

        // ── Confirm password match check on blur ─────────────────────
        var confirmInput = document.getElementById('confirm_password');
        var confirmError = document.getElementById('confirmError');

        if (confirmInput && pwdInput && confirmError) {
            confirmInput.addEventListener('blur', function () {
                if (this.value && this.value !== pwdInput.value) {
                    confirmError.textContent  = 'Passwords do not match.';
                    confirmError.style.display = 'block';
                } else {
                    confirmError.textContent  = '';
                    confirmError.style.display = 'none';
                }
            });
        }

        // ── Client-side validation on submit ─────────────────────────
        var form = document.getElementById('registerForm');
        if (form) {
            form.addEventListener('submit', function (e) {
                var valid = true;

                function showErr(id, msg) {
                    var el = document.getElementById(id);
                    if (el) { el.textContent = msg; el.style.display = 'block'; }
                    valid = false;
                }
                function clearErr(id) {
                    var el = document.getElementById(id);
                    if (el) { el.textContent = ''; el.style.display = 'none'; }
                }

                clearErr('fullNameError');
                clearErr('usernameError');
                clearErr('emailRegError');
                clearErr('passwordRegError');
                clearErr('confirmError');

                var fullName    = document.getElementById('full_name')      ? document.getElementById('full_name').value.trim()      : '';
                var username    = document.getElementById('username')       ? document.getElementById('username').value.trim()       : '';
                var email       = document.getElementById('reg_email')      ? document.getElementById('reg_email').value.trim()      : '';
                var pwd         = document.getElementById('reg_password')   ? document.getElementById('reg_password').value          : '';
                var confirmPwd  = document.getElementById('confirm_password')? document.getElementById('confirm_password').value     : '';

                if (fullName.length < 2)   showErr('fullNameError', 'Full name must be at least 2 characters.');
                if (!/^[a-zA-Z0-9_]{3,50}$/.test(username)) showErr('usernameError', 'Username must be 3–50 alphanumeric characters or underscores.');
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) showErr('emailRegError', 'Please enter a valid email address.');

                var score = checkStrength(pwd);
                if (score < 5) showErr('passwordRegError', 'Password must be 8+ chars with uppercase, lowercase, number, and special character.');
                if (pwd !== confirmPwd) showErr('confirmError', 'Passwords do not match.');

                if (!valid) e.preventDefault();
            });
        }
    })();
    </script>

</body>
</html>
