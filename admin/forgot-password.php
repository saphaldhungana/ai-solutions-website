<?php
/**
 * File: admin/forgot-password.php
 * Purpose: Step 1 — validate email, generate OTP, send via SMTP (PHPMailer)
 * Author: AI-Solutions Dev Team | Year: 2025
 */
session_start();
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("X-XSS-Protection: 1; mode=block");

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php'); exit();
}

require_once '../includes/db.php';
require_once '../includes/mailer.php';

$error   = '';
$success = false;

// Rate-limit: max 3 OTP sends per 15 min per session
if (!isset($_SESSION['otp_send_count']))  $_SESSION['otp_send_count']  = 0;
if (!isset($_SESSION['otp_send_window'])) $_SESSION['otp_send_window'] = time();
if (time() - $_SESSION['otp_send_window'] > 900) {
    $_SESSION['otp_send_count']  = 0;
    $_SESSION['otp_send_window'] = time();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($_SESSION['otp_send_count'] >= 3) {
        $mins = ceil((900 - (time() - $_SESSION['otp_send_window'])) / 60);
        $error = "Too many OTP requests. Please wait {$mins} minute(s) before trying again.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, username, email FROM admin_users WHERE email = ?");
            $stmt->execute([$email]);
            $admin = $stmt->fetch();

            // Always set success to prevent email enumeration
            $success = true;

            if ($admin) {
                // Generate cryptographically secure 6-digit OTP
                $otp     = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                $otpHash = password_hash($otp, PASSWORD_BCRYPT, ['cost' => 10]);
                $expires = gmdate('Y-m-d H:i:s', time() + 600); // 10 minutes, UTC

                // Invalidate previous unused tokens
                $pdo->prepare("UPDATE admin_otp_tokens SET used = 1 WHERE admin_id = ? AND used = 0")
                    ->execute([$admin['id']]);

                // Store new token
                $pdo->prepare("INSERT INTO admin_otp_tokens (admin_id, otp_hash, expires_at) VALUES (?, ?, ?)")
                    ->execute([$admin['id'], $otpHash, $expires]);

                // Store in session for verify step
                $_SESSION['otp_admin_id']    = $admin['id'];
                $_SESSION['otp_admin_email'] = $admin['email'];
                $_SESSION['otp_issued_at']   = time();
                $_SESSION['otp_attempts']    = 0;

                // Send via PHPMailer SMTP
                $result = sendOtpEmail($admin['email'], $admin['username'], $otp);
                if (!$result['ok']) {
                    // Log but don't expose SMTP errors to the user
                    error_log("OTP mail failed for admin #{$admin['id']}: " . $result['error']);
                }

                $_SESSION['otp_send_count']++;
            }

        } catch (PDOException $e) {
            error_log("Forgot password DB error: " . $e->getMessage());
            $error   = 'A system error occurred. Please try again later.';
            $success = false;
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
    <title>Forgot Password | AI-Solutions Admin</title>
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
                <!-- ── OTP Sent State ── -->
                <div class="otp-sent-state">
                    <div class="otp-sent-icon">
                        <i class="fa-solid fa-envelope-circle-check"></i>
                    </div>
                    <h2 class="login-heading" style="margin-top:1rem">Check Your Email</h2>
                    <p class="login-subheading">
                        If that email is registered, a 6-digit OTP has been sent.<br>
                        Check your <strong>inbox</strong> and <strong>spam folder</strong>.
                    </p>

                    <div class="otp-sent-info-box">
                        <div class="otp-sent-info-row">
                            <i class="fa-regular fa-clock"></i>
                            <span>Code expires in <strong>10 minutes</strong></span>
                        </div>
                        <div class="otp-sent-info-row">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>Never share your OTP with anyone</span>
                        </div>
                    </div>

                    <a href="verify-otp.php" class="btn btn-primary btn-full-width btn-lg-admin">
                        <i class="fa-solid fa-shield-check" style="margin-right:8px"></i>
                        Enter OTP Code
                    </a>

                    <p style="text-align:center;margin-top:1rem;font-size:0.82rem;color:var(--text-muted)">
                        Didn't receive it?
                        <a href="forgot-password.php" style="color:var(--accent-blue);font-weight:600;text-decoration:none">
                            <i class="fa-solid fa-rotate-right" style="margin-right:3px"></i>Resend OTP
                        </a>
                    </p>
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
                    <div class="reset-step active"><span>1</span><small>Email</small></div>
                    <div class="reset-step-line"></div>
                    <div class="reset-step"><span>2</span><small>OTP</small></div>
                    <div class="reset-step-line"></div>
                    <div class="reset-step"><span>3</span><small>Reset</small></div>
                </div>

                <div class="reset-icon-wrap">
                    <i class="fa-solid fa-envelope-circle-check"></i>
                </div>

                <h2 class="login-heading">Forgot Password?</h2>
                <p class="login-subheading">Enter your admin email address and we'll send you a secure one-time code.</p>

                <form method="POST" action="forgot-password.php" id="forgotForm" novalidate>
                    <div class="form-group">
                        <label for="email">
                            <i class="fa-solid fa-envelope" style="margin-right:6px;opacity:0.6"></i>
                            Email Address
                        </label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            placeholder="admin@ai-solutions.co.uk"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                            autocomplete="email"
                            autofocus
                            required
                        >
                        <span class="form-error-msg" id="emailErr"></span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full-width btn-lg-admin" id="sendBtn">
                        <i class="fa-solid fa-paper-plane" style="margin-right:8px"></i>
                        <span id="sendBtnText">Send OTP Code</span>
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
    var form    = document.getElementById('forgotForm');
    var sendBtn = document.getElementById('sendBtn');
    var btnText = document.getElementById('sendBtnText');

    if (!form) return;

    form.addEventListener('submit', function (e) {
        var emailVal = document.getElementById('email').value.trim();
        var err      = document.getElementById('emailErr');
        err.textContent  = '';
        err.style.display = 'none';

        if (!emailVal || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
            err.textContent   = 'Please enter a valid email address.';
            err.style.display = 'block';
            e.preventDefault();
            return;
        }

        // Show loading state
        if (sendBtn && btnText) {
            sendBtn.disabled  = true;
            btnText.innerHTML = '<i class="fa-solid fa-spinner fa-spin" style="margin-right:8px"></i>Sending…';
        }
    });
})();
</script>

</body>
</html>
