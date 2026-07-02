<?php
/**
 * File: admin/reset-password.php
 * Purpose: Step 3 — set new password after OTP verification
 * Author: AI-Solutions Dev Team | Year: 2025
 */
session_start();
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("X-XSS-Protection: 1; mode=block");

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php'); exit();
}

if (empty($_SESSION['otp_verified']) || empty($_SESSION['otp_reset_id'])) {
    header('Location: forgot-password.php'); exit();
}

if (time() > ($_SESSION['otp_reset_expiry'] ?? 0)) {
    unset($_SESSION['otp_verified'], $_SESSION['otp_reset_id'], $_SESSION['otp_reset_expiry']);
    header('Location: forgot-password.php?err=expired'); exit();
}

require_once '../includes/db.php';

$error   = '';
$success = false;
$adminId = (int) $_SESSION['otp_reset_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password        = $_POST['password']         ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $pwdErrors = [];
    if (strlen($password) < 8)                      $pwdErrors[] = 'at least 8 characters';
    if (!preg_match('/[A-Z]/', $password))           $pwdErrors[] = 'one uppercase letter';
    if (!preg_match('/[a-z]/', $password))           $pwdErrors[] = 'one lowercase letter';
    if (!preg_match('/[0-9]/', $password))           $pwdErrors[] = 'one number';
    if (!preg_match('/[^a-zA-Z0-9]/', $password))   $pwdErrors[] = 'one special character';

    if (!empty($pwdErrors)) {
        $error = 'Password must include: ' . implode(', ', $pwdErrors) . '.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("UPDATE admin_users SET password_hash = ? WHERE id = ?");
            $stmt->execute([$hash, $adminId]);

            if ($stmt->rowCount() > 0) {
                unset($_SESSION['otp_verified'], $_SESSION['otp_reset_id'], $_SESSION['otp_reset_expiry']);
                $success = true;
            } else {
                $error = 'Unable to update password. Please try again.';
            }
        } catch (PDOException $e) {
            error_log("Reset password error: " . $e->getMessage());
            $error = 'A system error occurred. Please try again.';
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
    <title>Reset Password | AI-Solutions Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300..800;1,9..40,300..800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-body">

<div class="login-wrapper">
    <div class="login-card">

        <div class="login-card-header">
            <div class="login-logo-circle"><span>🤖</span></div>
            <h1 class="login-card-title">AI-Solutions</h1>
            <p class="login-card-subtitle">Admin Portal</p>
        </div>

        <div class="login-card-body">

            <?php if ($success): ?>

                <div class="reset-success-wrap">
                    <div class="reset-success-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <h2 class="login-heading" style="margin-top:1.25rem">Password Updated!</h2>
                    <p class="login-subheading">
                        Your administrator password has been changed successfully.<br>
                        Sign in now with your new password.
                    </p>
                    <a href="login.php" class="btn btn-primary btn-full-width btn-lg-admin" style="margin-top:1.75rem">
                        <i class="fa-solid fa-right-to-bracket" style="margin-right:8px"></i>
                        Sign In Now
                    </a>
                </div>

            <?php else: ?>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-error" role="alert">
                        <i class="fa-solid fa-triangle-exclamation" style="margin-right:8px"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <!-- Step indicator -->
                <div class="reset-steps">
                    <div class="reset-step done"><span><i class="fa-solid fa-check"></i></span><small>Email</small></div>
                    <div class="reset-step-line active-line"></div>
                    <div class="reset-step done"><span><i class="fa-solid fa-check"></i></span><small>OTP</small></div>
                    <div class="reset-step-line active-line"></div>
                    <div class="reset-step active"><span>3</span><small>Reset</small></div>
                </div>

                <div class="reset-icon-wrap reset-icon-lock">
                    <i class="fa-solid fa-lock-open"></i>
                </div>

                <h2 class="login-heading">Set New Password</h2>
                <p class="login-subheading">Choose a strong, unique password for your account.</p>

                <form method="POST" action="reset-password.php" id="resetForm" novalidate>

                    <div class="form-group">
                        <label for="password">
                            <i class="fa-solid fa-lock" style="margin-right:6px;opacity:0.6"></i>
                            New Password
                        </label>
                        <div class="password-input-wrapper">
                            <input type="password" name="password" id="password"
                                   class="form-control" placeholder="Min. 8 characters"
                                   autocomplete="new-password" required>
                            <button type="button" class="password-toggle" id="togglePwd" tabindex="-1" aria-label="Toggle">
                                <i class="fa-solid fa-eye" id="togglePwdIcon"></i>
                            </button>
                        </div>
                        <span class="form-error-msg" id="pwdError"></span>
                        <div class="password-strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                        <small id="strengthLabel" class="strength-label-text"></small>
                    </div>

                    <!-- Live requirements checklist -->
                    <ul class="pwd-requirements" id="pwdChecklist" aria-live="polite">
                        <li id="req-len"   class="req"><i class="fa-solid fa-circle"></i> At least 8 characters</li>
                        <li id="req-upper" class="req"><i class="fa-solid fa-circle"></i> One uppercase (A–Z)</li>
                        <li id="req-lower" class="req"><i class="fa-solid fa-circle"></i> One lowercase (a–z)</li>
                        <li id="req-num"   class="req"><i class="fa-solid fa-circle"></i> One number (0–9)</li>
                        <li id="req-spec"  class="req"><i class="fa-solid fa-circle"></i> One special character</li>
                    </ul>

                    <div class="form-group" style="margin-top:1.1rem">
                        <label for="confirm_password">
                            <i class="fa-solid fa-lock-open" style="margin-right:6px;opacity:0.6"></i>
                            Confirm New Password
                        </label>
                        <div class="password-input-wrapper">
                            <input type="password" name="confirm_password" id="confirm_password"
                                   class="form-control" placeholder="Repeat your new password"
                                   autocomplete="new-password" required>
                            <button type="button" class="password-toggle" id="toggleConfirm" tabindex="-1" aria-label="Toggle">
                                <i class="fa-solid fa-eye" id="toggleConfirmIcon"></i>
                            </button>
                        </div>
                        <span class="form-error-msg" id="confirmError"></span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full-width btn-lg-admin" style="margin-top:0.5rem">
                        <i class="fa-solid fa-floppy-disk" style="margin-right:8px"></i>
                        Update Password
                    </button>
                </form>

                <div class="login-divider"><span>or</span></div>
                <a href="login.php" class="btn-outline-register">
                    <i class="fa-solid fa-arrow-left" style="margin-right:8px"></i>
                    Back to Sign In
                </a>

            <?php endif; ?>

            <p class="login-security-note">
                <i class="fa-solid fa-shield-halved" style="margin-right:5px;color:var(--accent-teal)"></i>
                Secure access only. Unauthorised use is strictly prohibited.
            </p>

        </div>
    </div>
</div>

<script>
(function () {
    'use strict';

    function makeToggle(btnId, inputId, iconId) {
        var b = document.getElementById(btnId), i = document.getElementById(inputId), ic = document.getElementById(iconId);
        if (!b || !i || !ic) return;
        b.addEventListener('click', function () {
            var p = i.type === 'password';
            i.type = p ? 'text' : 'password';
            ic.className = p ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
        });
    }
    makeToggle('togglePwd',     'password',         'togglePwdIcon');
    makeToggle('toggleConfirm', 'confirm_password', 'toggleConfirmIcon');

    var rules = [
        { id: 'req-len',   test: function (v) { return v.length >= 8; } },
        { id: 'req-upper', test: function (v) { return /[A-Z]/.test(v); } },
        { id: 'req-lower', test: function (v) { return /[a-z]/.test(v); } },
        { id: 'req-num',   test: function (v) { return /[0-9]/.test(v); } },
        { id: 'req-spec',  test: function (v) { return /[^a-zA-Z0-9]/.test(v); } },
    ];

    function updateChecklist(val) {
        var score = 0;
        rules.forEach(function (r) {
            var el = document.getElementById(r.id), pass = r.test(val);
            if (pass) score++;
            if (el) {
                el.classList.toggle('req-pass', pass);
                el.querySelector('i').className = pass ? 'fa-solid fa-circle-check' : 'fa-solid fa-circle';
            }
        });
        return score;
    }

    var pwdInput = document.getElementById('password');
    var fill     = document.getElementById('strengthFill');
    var lbl      = document.getElementById('strengthLabel');

    if (pwdInput) {
        pwdInput.addEventListener('input', function () {
            var v = this.value, s = updateChecklist(v);
            if (fill) fill.className = 'strength-fill';
            if (!v) { if (fill) fill.style.width = '0%'; if (lbl) lbl.textContent = ''; return; }
            if (s <= 2) {
                if (fill) fill.classList.add('strength-weak');
                if (lbl) { lbl.textContent = 'Weak'; lbl.style.color = '#EF4444'; }
            } else if (s <= 3) {
                if (fill) fill.classList.add('strength-fair');
                if (lbl) { lbl.textContent = 'Fair'; lbl.style.color = '#F59E0B'; }
            } else {
                if (fill) fill.classList.add('strength-strong');
                if (lbl) { lbl.textContent = 'Strong'; lbl.style.color = '#10B981'; }
            }
        });
    }

    var confirmInput = document.getElementById('confirm_password');
    var confirmErr   = document.getElementById('confirmError');
    if (confirmInput && pwdInput && confirmErr) {
        confirmInput.addEventListener('blur', function () {
            if (this.value && this.value !== pwdInput.value) {
                confirmErr.textContent = 'Passwords do not match.'; confirmErr.style.display = 'block';
            } else { confirmErr.textContent = ''; confirmErr.style.display = 'none'; }
        });
    }

    var form   = document.getElementById('resetForm');
    var pwdErr = document.getElementById('pwdError');
    if (form) {
        form.addEventListener('submit', function (e) {
            var valid = true;
            var p = pwdInput ? pwdInput.value : '';
            var c = confirmInput ? confirmInput.value : '';
            if (pwdErr) { pwdErr.textContent = ''; pwdErr.style.display = 'none'; }
            if (confirmErr) { confirmErr.textContent = ''; confirmErr.style.display = 'none'; }
            if (updateChecklist(p) < 5) {
                if (pwdErr) { pwdErr.textContent = 'Password does not meet all requirements.'; pwdErr.style.display = 'block'; }
                valid = false;
            }
            if (p !== c) {
                if (confirmErr) { confirmErr.textContent = 'Passwords do not match.'; confirmErr.style.display = 'block'; }
                valid = false;
            }
            if (!valid) e.preventDefault();
        });
    }
})();
</script>

</body>
</html>
