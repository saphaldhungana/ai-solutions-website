<?php
/**
 * File: admin/test-mail.php
 * Purpose: SMTP connection tester — run once, then DELETE this file.
 * Visit: http://localhost/[your-path]/admin/test-mail.php
 */
session_start();
// Basic protection — only accessible when logged in OR from localhost
$isLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1']);
$isAdmin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
if (!$isLocal && !$isAdmin) {
    http_response_code(403); die('Access denied.');
}

require_once '../includes/db.php';

$testResult = null;
$configOk   = false;
$testEmail  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $testEmail = trim($_POST['test_email'] ?? '');
}

// Load PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception as MailerException;

require_once '../includes/phpmailer/PHPMailer.php';
require_once '../includes/phpmailer/SMTP.php';
require_once '../includes/phpmailer/Exception.php';

// Read current config from mailer.php constants safely
$configFile = file_get_contents('../includes/mailer.php');
preg_match("/define\('SMTP_USER',\s*'([^']+)'\)/",      $configFile, $m1);
preg_match("/define\('SMTP_PASS',\s*'([^']+)'\)/",      $configFile, $m2);
preg_match("/define\('SMTP_HOST',\s*'([^']+)'\)/",      $configFile, $m3);
preg_match("/define\('SMTP_PORT',\s*(\d+)\)/",           $configFile, $m4);
preg_match("/define\('SMTP_FROM_NAME',\s*'([^']+)'\)/", $configFile, $m5);

$cfg = [
    'host'      => $m3[1] ?? '',
    'port'      => $m4[1] ?? 587,
    'user'      => $m1[1] ?? '',
    'pass'      => $m2[1] ?? '',
    'from_name' => $m5[1] ?? 'AI-Solutions Admin',
];

$placeholders = ['your-email@gmail.com', 'your-app-password-here', ''];
$configOk = !in_array($cfg['user'], $placeholders) && !in_array($cfg['pass'], $placeholders);

// ── Handle SMTP update form ───────────────────────────────────────────────────
$updateMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_config') {
    $newUser = trim($_POST['smtp_user'] ?? '');
    $newPass = trim($_POST['smtp_pass'] ?? '');
    $newHost = trim($_POST['smtp_host'] ?? 'smtp.gmail.com');
    $newPort = (int) ($_POST['smtp_port'] ?? 587);
    $newName = trim($_POST['smtp_name'] ?? 'AI-Solutions Admin');

    if (!filter_var($newUser, FILTER_VALIDATE_EMAIL)) {
        $updateMsg = ['ok' => false, 'msg' => 'Invalid SMTP username email address.'];
    } elseif (strlen($newPass) < 4) {
        $updateMsg = ['ok' => false, 'msg' => 'Password too short.'];
    } else {
        $content = file_get_contents('../includes/mailer.php');
        $content = preg_replace("/define\('SMTP_HOST',\s*'[^']*'\)/",      "define('SMTP_HOST',      '{$newHost}')",  $content);
        $content = preg_replace("/define\('SMTP_PORT',\s*\d+\)/",           "define('SMTP_PORT',      {$newPort})",    $content);
        $content = preg_replace("/define\('SMTP_USER',\s*'[^']*'\)/",      "define('SMTP_USER',      '{$newUser}')",  $content);
        $content = preg_replace("/define\('SMTP_PASS',\s*'[^']*'\)/",      "define('SMTP_PASS',      '{$newPass}')",  $content);
        $content = preg_replace("/define\('SMTP_FROM_EMAIL',\s*'[^']*'\)/","define('SMTP_FROM_EMAIL','{$newUser}')",  $content);
        $content = preg_replace("/define\('SMTP_FROM_NAME',\s*'[^']*'\)/", "define('SMTP_FROM_NAME', '{$newName}')",  $content);

        if (file_put_contents('../includes/mailer.php', $content) !== false) {
            $updateMsg = ['ok' => true, 'msg' => 'Configuration saved successfully.'];
            // Refresh config vars
            $cfg = ['host' => $newHost, 'port' => $newPort, 'user' => $newUser,
                    'pass' => $newPass, 'from_name' => $newName];
            $configOk = true;
        } else {
            $updateMsg = ['ok' => false, 'msg' => 'Could not write mailer.php — check file permissions.'];
        }
    }
}

// ── Handle test send ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send_test') {
    $testEmail = trim($_POST['test_email'] ?? '');
    if (!filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {
        $testResult = ['ok' => false, 'msg' => 'Invalid recipient email address.'];
    } elseif (!$configOk) {
        $testResult = ['ok' => false, 'msg' => 'SMTP credentials not configured. Save config first.'];
    } else {
        // Re-read latest config
        $cfgFile = file_get_contents('../includes/mailer.php');
        preg_match("/define\('SMTP_USER',\s*'([^']+)'\)/",      $cfgFile, $u);
        preg_match("/define\('SMTP_PASS',\s*'([^']+)'\)/",      $cfgFile, $p);
        preg_match("/define\('SMTP_HOST',\s*'([^']+)'\)/",      $cfgFile, $h);
        preg_match("/define\('SMTP_PORT',\s*(\d+)\)/",           $cfgFile, $po);
        preg_match("/define\('SMTP_FROM_NAME',\s*'([^']+)'\)/", $cfgFile, $fn);

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = $h[1]  ?? 'smtp.gmail.com';
            $mail->Port       = (int)($po[1] ?? 587);
            $mail->SMTPAuth   = true;
            $mail->Username   = $u[1]  ?? '';
            $mail->Password   = $p[1]  ?? '';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->CharSet    = 'UTF-8';
            $mail->Timeout    = 15;
            $mail->SMTPDebug  = SMTP::DEBUG_OFF;

            $mail->setFrom($u[1] ?? '', $fn[1] ?? 'AI-Solutions');
            $mail->addAddress($testEmail);
            $mail->isHTML(true);
            $mail->Subject = 'AI-Solutions — SMTP Test Email';
            $mail->Body    = '<div style="font-family:sans-serif;padding:30px;background:#F0F4FF;border-radius:12px;max-width:480px;margin:auto">
                               <h2 style="color:#0A0F2C;margin:0 0 10px">✅ SMTP is working!</h2>
                               <p style="color:#4A5568">Your AI-Solutions admin portal can now send OTP emails.</p>
                               <p style="color:#94A3B8;font-size:12px;margin-top:20px">Sent at: ' . date('d M Y H:i:s') . '</p></div>';
            $mail->AltBody = 'SMTP Test — AI-Solutions admin portal email is working correctly.';
            $mail->send();
            $testResult = ['ok' => true, 'msg' => "Test email sent successfully to {$testEmail}. Check your inbox (and spam folder)."];
        } catch (MailerException $e) {
            $testResult = ['ok' => false, 'msg' => 'SMTP Error: ' . $mail->ErrorInfo];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>SMTP Configuration | AI-Solutions</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'DM Sans',sans-serif;background:#0A0F2C;min-height:100vh;padding:32px 16px;color:#F5F7FA}
        .page{max-width:640px;margin:0 auto}
        .header{text-align:center;margin-bottom:32px}
        .header h1{font-family:'Syne',sans-serif;font-size:1.6rem;color:#ffffff;margin-bottom:6px}
        .header p{color:rgba(245,247,250,0.5);font-size:0.85rem}
        .card{background:#111827;border-radius:16px;padding:28px;margin-bottom:20px;border:1px solid rgba(255,255,255,0.06)}
        .card-title{font-family:'Syne',sans-serif;font-size:1rem;font-weight:700;color:#00A8FF;margin-bottom:18px;display:flex;align-items:center;gap:8px}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        .form-group{margin-bottom:16px}
        .form-group label{display:block;font-size:0.8rem;font-weight:600;color:rgba(245,247,250,0.6);margin-bottom:6px;letter-spacing:0.3px;text-transform:uppercase}
        .form-control{width:100%;padding:11px 14px;background:#1A2236;border:1.5px solid rgba(255,255,255,0.1);border-radius:8px;color:#F5F7FA;font-family:inherit;font-size:0.9rem;transition:border-color .2s}
        .form-control:focus{outline:none;border-color:#00A8FF;background:#1E2A42}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:9999px;font-weight:700;font-size:0.88rem;cursor:pointer;border:none;transition:all .2s;font-family:inherit}
        .btn-primary{background:linear-gradient(135deg,#00A8FF,#00D4AA);color:#fff}
        .btn-primary:hover{box-shadow:0 0 20px rgba(0,168,255,0.4);transform:translateY(-1px)}
        .btn-outline{background:transparent;border:2px solid #00A8FF;color:#00A8FF}
        .btn-outline:hover{background:#00A8FF;color:#fff}
        .btn-full{width:100%;justify-content:center;margin-top:6px}
        .alert{padding:13px 16px;border-radius:10px;font-size:0.87rem;margin-bottom:18px;display:flex;align-items:flex-start;gap:10px;line-height:1.5}
        .alert-ok{background:rgba(16,185,129,0.12);border:1px solid rgba(16,185,129,0.3);color:#10B981}
        .alert-err{background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.3);color:#EF4444}
        .status-row{display:flex;align-items:center;gap:10px;padding:12px 16px;background:#0D1527;border-radius:10px;margin-bottom:20px}
        .status-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0}
        .dot-ok{background:#10B981;box-shadow:0 0 8px rgba(16,185,129,0.5)}
        .dot-err{background:#EF4444;box-shadow:0 0 8px rgba(239,68,68,0.5)}
        .status-text{font-size:0.85rem;font-weight:600}
        .instructions{background:#0D1527;border-left:3px solid #00A8FF;border-radius:0 10px 10px 0;padding:16px 18px;font-size:0.82rem;color:rgba(245,247,250,0.7);line-height:1.8;margin-top:16px}
        .instructions strong{color:#00A8FF}
        .instructions a{color:#00D4AA}
        .instructions ol{padding-left:18px;margin-top:8px}
        .back-link{display:inline-flex;align-items:center;gap:6px;color:rgba(245,247,250,0.5);font-size:0.82rem;text-decoration:none;margin-bottom:20px;transition:color .2s}
        .back-link:hover{color:#00A8FF}
        code{background:#0D1527;padding:2px 7px;border-radius:4px;font-family:monospace;font-size:0.85em;color:#00A8FF}
        .warn-box{background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.3);border-radius:10px;padding:12px 16px;font-size:0.82rem;color:#F59E0B;margin-top:16px;line-height:1.6}
        @media(max-width:500px){.form-row{grid-template-columns:1fr}}
    </style>
</head>
<body>
<div class="page">
    <a href="login.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Login</a>

    <div class="header">
        <h1>🤖 AI-Solutions — SMTP Setup</h1>
        <p>Configure your email credentials to send OTP password-reset codes</p>
    </div>

    <!-- Status -->
    <div class="status-row">
        <div class="status-dot <?= $configOk ? 'dot-ok' : 'dot-err' ?>"></div>
        <span class="status-text">
            SMTP Status:
            <?php if ($configOk): ?>
                Credentials configured — ready to send
            <?php else: ?>
                Not configured — placeholder credentials detected
            <?php endif; ?>
        </span>
    </div>

    <!-- Update config -->
    <div class="card">
        <div class="card-title"><i class="fa-solid fa-gear"></i> SMTP Configuration</div>

        <?php if ($updateMsg): ?>
            <div class="alert <?= $updateMsg['ok'] ? 'alert-ok' : 'alert-err' ?>">
                <i class="fa-solid <?= $updateMsg['ok'] ? 'fa-circle-check' : 'fa-triangle-exclamation' ?>"></i>
                <span><?= htmlspecialchars($updateMsg['msg']) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="action" value="save_config">

            <div class="form-row">
                <div class="form-group">
                    <label>SMTP Host</label>
                    <input type="text" name="smtp_host" class="form-control"
                           value="<?= htmlspecialchars($cfg['host']) ?>" placeholder="smtp.gmail.com">
                </div>
                <div class="form-group">
                    <label>SMTP Port</label>
                    <input type="number" name="smtp_port" class="form-control"
                           value="<?= htmlspecialchars($cfg['port']) ?>" placeholder="587">
                </div>
            </div>

            <div class="form-group">
                <label>Gmail Address (SMTP Username)</label>
                <input type="email" name="smtp_user" class="form-control"
                       value="<?= $configOk ? htmlspecialchars($cfg['user']) : '' ?>"
                       placeholder="youraddress@gmail.com" required>
            </div>

            <div class="form-group">
                <label>Gmail App Password</label>
                <input type="text" name="smtp_pass" class="form-control"
                       value="<?= $configOk ? htmlspecialchars($cfg['pass']) : '' ?>"
                       placeholder="xxxx xxxx xxxx xxxx  (16 characters, no spaces needed)" required>
            </div>

            <div class="form-group">
                <label>Sender Display Name</label>
                <input type="text" name="smtp_name" class="form-control"
                       value="<?= htmlspecialchars($cfg['from_name']) ?>" placeholder="AI-Solutions Admin">
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                <i class="fa-solid fa-floppy-disk"></i> Save Configuration
            </button>
        </form>

        <div class="instructions">
            <strong>How to get a Gmail App Password:</strong>
            <ol>
                <li>Go to your Google Account → <a href="https://myaccount.google.com/security" target="_blank">Security</a></li>
                <li>Enable <strong>2-Step Verification</strong> (required)</li>
                <li>Go to <a href="https://myaccount.google.com/apppasswords" target="_blank">myaccount.google.com/apppasswords</a></li>
                <li>Click <strong>Create</strong>, type a name (e.g. <em>AI-Solutions</em>)</li>
                <li>Copy the <strong>16-character code</strong> and paste it above</li>
            </ol>
            <br>
            Using <strong>Outlook/Hotmail?</strong> Change host to <code>smtp-mail.outlook.com</code>, port <code>587</code>, and use your normal Outlook password.
        </div>
    </div>

    <!-- Test send -->
    <div class="card">
        <div class="card-title"><i class="fa-solid fa-paper-plane"></i> Test Email Send</div>

        <?php if ($testResult): ?>
            <div class="alert <?= $testResult['ok'] ? 'alert-ok' : 'alert-err' ?>">
                <i class="fa-solid <?= $testResult['ok'] ? 'fa-circle-check' : 'fa-triangle-exclamation' ?>"></i>
                <div><?= htmlspecialchars($testResult['msg']) ?></div>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="action" value="send_test">
            <div class="form-group">
                <label>Send Test OTP Email To</label>
                <input type="email" name="test_email" class="form-control"
                       value="<?= htmlspecialchars($testEmail) ?>"
                       placeholder="your-mobile-email@gmail.com" required>
            </div>
            <button type="submit" class="btn btn-primary btn-full" <?= !$configOk ? 'disabled style="opacity:.5;cursor:not-allowed"' : '' ?>>
                <i class="fa-solid fa-paper-plane"></i> Send Test Email
            </button>
        </form>
    </div>

    <div class="warn-box">
        <i class="fa-solid fa-triangle-exclamation" style="margin-right:6px"></i>
        <strong>Security:</strong> Delete <code>admin/test-mail.php</code> once your SMTP is working correctly.
    </div>
</div>
</body>
</html>
