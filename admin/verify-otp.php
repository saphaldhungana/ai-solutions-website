<?php
/**
 * File: admin/verify-otp.php
 * Purpose: Step 2 — verify 6-digit OTP with premium UI
 * Author: AI-Solutions Dev Team | Year: 2025
 */
session_start();
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("X-XSS-Protection: 1; mode=block");

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php'); exit();
}

if (empty($_SESSION['otp_admin_id'])) {
    header('Location: forgot-password.php'); exit();
}

require_once '../includes/db.php';

$error   = '';
$adminId = (int) $_SESSION['otp_admin_id'];

if (!isset($_SESSION['otp_attempts'])) $_SESSION['otp_attempts'] = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_SESSION['otp_attempts'] >= 5) {
        unset($_SESSION['otp_admin_id'], $_SESSION['otp_admin_email'],
              $_SESSION['otp_issued_at'], $_SESSION['otp_attempts']);
        header('Location: forgot-password.php?err=toomany'); exit();
    }

    // Collect 6 digit inputs
    $otp = '';
    for ($i = 1; $i <= 6; $i++) {
        $otp .= preg_replace('/\D/', '', $_POST['d' . $i] ?? '');
    }

    if (strlen($otp) !== 6) {
        $error = 'Please enter all 6 digits of your OTP code.';
    } else {
        try {
            // Fetch latest unused token — check expiry in PHP to avoid timezone mismatches
            $stmt = $pdo->prepare(
                "SELECT id, otp_hash, expires_at FROM admin_otp_tokens
                 WHERE admin_id = ? AND used = 0
                 ORDER BY created_at DESC LIMIT 1"
            );
            $stmt->execute([$adminId]);
            $token = $stmt->fetch();

            // PHP-side expiry check (UTC-safe)
            $tokenValid = $token && (strtotime($token['expires_at'] . ' UTC') > time());

            if ($tokenValid && password_verify($otp, $token['otp_hash'])) {
                $pdo->prepare("UPDATE admin_otp_tokens SET used = 1 WHERE id = ?")
                    ->execute([$token['id']]);

                $_SESSION['otp_verified']     = true;
                $_SESSION['otp_reset_id']     = $adminId;
                $_SESSION['otp_reset_expiry'] = time() + 600;

                unset($_SESSION['otp_admin_id'], $_SESSION['otp_admin_email'],
                      $_SESSION['otp_issued_at'], $_SESSION['otp_attempts'],
                      $_SESSION['otp_send_count'], $_SESSION['otp_send_window']);

                header('Location: reset-password.php'); exit();
            } else {
                $_SESSION['otp_attempts']++;
                $remaining = 5 - $_SESSION['otp_attempts'];
                if ($remaining <= 0) {
                    unset($_SESSION['otp_admin_id'], $_SESSION['otp_admin_email'],
                          $_SESSION['otp_issued_at'], $_SESSION['otp_attempts']);
                    header('Location: forgot-password.php?err=toomany'); exit();
                }
                if ($token && !$tokenValid) {
                    $error = "OTP has expired. Please request a new code.";
                } else {
                    $error = "Invalid OTP. {$remaining} attempt" . ($remaining === 1 ? '' : 's') . " remaining.";
                }
            }
        } catch (PDOException $e) {
            error_log("Verify OTP error: " . $e->getMessage());
            $error = 'A system error occurred. Please try again.';
        }
    }
}

$issuedAt   = $_SESSION['otp_issued_at'] ?? time();
$expiresIn  = max(0, ($issuedAt + 600) - time());
$adminEmail = $_SESSION['otp_admin_email'] ?? '';

function maskEmail(string $email): string {
    if (!str_contains($email, '@')) return '***@***.***';
    [$local, $domain] = explode('@', $email, 2);
    $visible = min(2, strlen($local));
    return substr($local, 0, $visible) . str_repeat('*', max(1, strlen($local) - $visible)) . '@' . $domain;
}
$maskedEmail = $adminEmail ? maskEmail($adminEmail) : '***@***.***';
$attemptsLeft = 5 - ($_SESSION['otp_attempts'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Verify OTP | AI-Solutions Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300..800;1,9..40,300..800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-body">

<div class="login-wrapper" style="max-width:480px">
    <div class="login-card">

        <div class="login-card-header">
            <div class="login-logo-circle"><span>🤖</span></div>
            <h1 class="login-card-title">AI-Solutions</h1>
            <p class="login-card-subtitle">Admin Portal</p>
        </div>

        <div class="login-card-body">

            <!-- Error banner -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-error otp-error-shake" role="alert">
                    <i class="fa-solid fa-triangle-exclamation" style="margin-right:8px"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- Step indicator -->
            <div class="reset-steps">
                <div class="reset-step done"><span><i class="fa-solid fa-check"></i></span><small>Email</small></div>
                <div class="reset-step-line active-line"></div>
                <div class="reset-step active"><span>2</span><small>OTP</small></div>
                <div class="reset-step-line"></div>
                <div class="reset-step"><span>3</span><small>Reset</small></div>
            </div>

            <!-- Icon -->
            <div class="reset-icon-wrap reset-icon-otp">
                <i class="fa-solid fa-mobile-screen-button"></i>
            </div>

            <h2 class="login-heading">Enter OTP Code</h2>
            <p class="login-subheading">
                We sent a 6-digit code to<br>
                <strong class="otp-email-display"><?= htmlspecialchars($maskedEmail) ?></strong>
            </p>

            <!-- Countdown timer -->
            <div class="otp-timer-wrap" id="timerWrap">
                <i class="fa-regular fa-clock"></i>
                <span>Code expires in <strong id="countdown"><?= gmdate('i:s', $expiresIn) ?></strong></span>
            </div>

            <!-- OTP form -->
            <form method="POST" action="verify-otp.php" id="otpForm" novalidate>

                <!-- Premium 6-box OTP input -->
                <div class="otp-inputs-row" role="group" aria-label="Enter your 6-digit OTP">
                    <?php for ($i = 1; $i <= 6; $i++): ?>
                        <input
                            type="text"
                            name="d<?= $i ?>"
                            id="d<?= $i ?>"
                            class="otp-digit <?= !empty($error) ? 'otp-digit-error' : '' ?>"
                            maxlength="1"
                            inputmode="numeric"
                            pattern="[0-9]"
                            autocomplete="<?= $i === 1 ? 'one-time-code' : 'off' ?>"
                            aria-label="Digit <?= $i ?> of 6"
                        >
                    <?php endfor; ?>
                </div>

                <!-- Attempts indicator -->
                <?php if ($attemptsLeft < 5): ?>
                    <p class="otp-attempts-left">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <?= $attemptsLeft ?> attempt<?= $attemptsLeft === 1 ? '' : 's' ?> remaining
                    </p>
                <?php endif; ?>

                <button type="submit" class="btn btn-primary btn-full-width btn-lg-admin" id="verifyBtn" style="margin-top:1.5rem">
                    <i class="fa-solid fa-shield-check" style="margin-right:8px"></i>
                    Verify OTP
                </button>
            </form>

            <!-- Resend -->
            <div class="otp-resend-row">
                <span>Didn't receive the code?</span>
                <a href="forgot-password.php" class="otp-resend-link">
                    <i class="fa-solid fa-rotate-right"></i> Resend
                </a>
            </div>

            <div class="login-divider"><span>or</span></div>

            <a href="login.php" class="btn-outline-register">
                <i class="fa-solid fa-arrow-left" style="margin-right:8px"></i>
                Back to Sign In
            </a>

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

    var inputs  = Array.from(document.querySelectorAll('.otp-digit'));
    var form    = document.getElementById('otpForm');
    var verifyBtn = document.getElementById('verifyBtn');

    // ── Auto-focus first empty input on load ─────────────────────────
    var firstEmpty = inputs.find(function (i) { return !i.value; });
    if (firstEmpty) firstEmpty.focus();

    // ── Input handling ───────────────────────────────────────────────
    inputs.forEach(function (input, idx) {

        // Only allow digits
        input.addEventListener('keydown', function (e) {
            // Backspace: clear current or go back
            if (e.key === 'Backspace') {
                e.preventDefault();
                if (this.value) {
                    this.value = '';
                    updateBoxState(this, false);
                } else if (idx > 0) {
                    inputs[idx - 1].value = '';
                    updateBoxState(inputs[idx - 1], false);
                    inputs[idx - 1].focus();
                }
                return;
            }
            // Arrow keys
            if (e.key === 'ArrowLeft'  && idx > 0)               { inputs[idx - 1].focus(); return; }
            if (e.key === 'ArrowRight' && idx < inputs.length - 1){ inputs[idx + 1].focus(); return; }
            // Block non-digit, non-control keys
            if (e.key.length === 1 && !/[0-9]/.test(e.key)) {
                e.preventDefault();
            }
        });

        input.addEventListener('input', function () {
            var val = this.value.replace(/\D/g, '').slice(-1);
            this.value = val;
            updateBoxState(this, !!val);

            if (val && idx < inputs.length - 1) {
                inputs[idx + 1].focus();
            }
            checkAllFilled();
        });

        input.addEventListener('focus', function () {
            this.select();
            this.classList.add('otp-digit-focus');
        });

        input.addEventListener('blur', function () {
            this.classList.remove('otp-digit-focus');
        });
    });

    // ── Paste anywhere on the row ─────────────────────────────────────
    document.getElementById('otpForm').addEventListener('paste', function (e) {
        e.preventDefault();
        var pasted = (e.clipboardData || window.clipboardData)
                        .getData('text').replace(/\D/g, '').slice(0, 6);
        pasted.split('').forEach(function (ch, i) {
            if (inputs[i]) {
                inputs[i].value = ch;
                updateBoxState(inputs[i], true);
            }
        });
        var next = inputs[Math.min(pasted.length, inputs.length - 1)];
        if (next) next.focus();
        checkAllFilled();
    });

    function updateBoxState(input, filled) {
        input.classList.toggle('otp-digit-filled', filled);
        input.classList.remove('otp-digit-error');
    }

    function checkAllFilled() {
        var allFilled = inputs.every(function (i) { return i.value.length === 1; });
        if (allFilled) {
            // Visual feedback then submit
            inputs.forEach(function (i) { i.classList.add('otp-digit-filled'); });
            if (verifyBtn) {
                verifyBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin" style="margin-right:8px"></i>Verifying…';
                verifyBtn.disabled = true;
            }
            setTimeout(function () { form.submit(); }, 300);
        }
    }

    // ── Countdown timer ──────────────────────────────────────────────
    var remaining = <?= (int) $expiresIn ?>;
    var timerWrap = document.getElementById('timerWrap');
    var countEl   = document.getElementById('countdown');

    function renderExpired() {
        if (timerWrap) {
            timerWrap.className = 'otp-timer-wrap otp-timer-expired';
            timerWrap.innerHTML =
                '<i class="fa-solid fa-circle-xmark"></i>' +
                '<span>OTP expired. <a href="forgot-password.php" ' +
                'style="color:var(--accent-blue);font-weight:700;text-decoration:none">Request a new one</a></span>';
        }
        inputs.forEach(function (i) { i.disabled = true; });
        if (verifyBtn) verifyBtn.disabled = true;
    }

    if (remaining <= 0) {
        renderExpired();
    } else {
        var timer = setInterval(function () {
            remaining--;
            if (remaining <= 0) {
                clearInterval(timer);
                renderExpired();
                return;
            }
            var m = Math.floor(remaining / 60);
            var s = remaining % 60;
            if (countEl) countEl.textContent = (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
            if (timerWrap && remaining <= 60) timerWrap.classList.add('otp-timer-urgent');
        }, 1000);
    }
})();
</script>

</body>
</html>
