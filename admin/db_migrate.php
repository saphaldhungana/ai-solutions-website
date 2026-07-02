<?php
/**
 * File: admin/db_migrate.php
 * Purpose: Manual one-time DB schema migration tool.
 *          The migration also runs automatically via includes/db.php on every request,
 *          so visiting this file is only needed for diagnostics or manual verification.
 * Author: AI-Solutions Dev Team | Year: 2025
 */
require_once '../includes/db.php';

$messages = [];
$errors   = [];

try {
    // Verify columns now exist
    $cols = $pdo->query(
        "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'admin_users'
         ORDER BY ORDINAL_POSITION"
    )->fetchAll(PDO::FETCH_COLUMN);

    $messages[] = '📋 Current admin_users columns: ' . implode(', ', $cols);

    $required = ['id', 'username', 'email', 'password_hash', 'created_at'];
    foreach ($required as $col) {
        if (in_array($col, $cols)) {
            $messages[] = '✅ Column present: ' . $col;
        } else {
            $errors[] = '❌ Missing column: ' . $col;
        }
    }

    // Verify admin row
    $admin = $pdo->query("SELECT username, email, created_at FROM admin_users WHERE username = 'admin'")->fetch();
    if ($admin) {
        $messages[] = '✅ Default admin exists — username: ' . htmlspecialchars($admin['username'])
                    . ', email: ' . htmlspecialchars($admin['email']);
    } else {
        $errors[] = '⚠️ No admin user found. Run sql/setup.sql in phpMyAdmin to create one.';
    }

    // Count total admins
    $total = $pdo->query("SELECT COUNT(*) FROM admin_users")->fetchColumn();
    $messages[] = '👥 Total admin accounts: ' . $total;

} catch (PDOException $e) {
    $errors[] = '❌ Error: ' . htmlspecialchars($e->getMessage());
}

$allGood = empty($errors);
?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DB Migration Check | AI-Solutions</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI',sans-serif; background:#0A0F2C; color:#F5F7FA;
               display:flex; align-items:center; justify-content:center;
               min-height:100vh; padding:20px; }
        .box { background:#111827; border-radius:16px; padding:40px;
               max-width:640px; width:100%; box-shadow:0 25px 60px rgba(0,0,0,0.5);
               border:1px solid rgba(255,255,255,0.06); }
        .logo { font-size:1.6rem; font-weight:800; margin-bottom:6px; }
        .logo span { color:#00A8FF; }
        h1 { font-size:1.2rem; color:#00A8FF; margin-bottom:4px; }
        .sub { color:rgba(245,247,250,0.45); font-size:0.82rem; margin-bottom:24px; }
        .msg { padding:10px 14px; margin-bottom:8px; border-radius:8px; font-size:0.85rem; line-height:1.5; }
        .ok  { background:rgba(16,185,129,0.1); border:1px solid rgba(16,185,129,0.3); color:#10B981; }
        .err { background:rgba(239,68,68,0.1);  border:1px solid rgba(239,68,68,0.3);  color:#EF4444; }
        .status-banner { padding:16px 20px; border-radius:10px; margin-bottom:24px; font-weight:700; font-size:0.95rem; }
        .banner-ok  { background:rgba(16,185,129,0.12); border:1px solid #10B981; color:#10B981; }
        .banner-err { background:rgba(239,68,68,0.12);  border:1px solid #EF4444;  color:#EF4444; }
        .warn { background:rgba(245,158,11,0.1); border:1px solid rgba(245,158,11,0.3);
                border-radius:8px; padding:14px 18px; margin-top:20px;
                font-size:0.82rem; color:#F59E0B; line-height:1.6; }
        .actions { margin-top:24px; display:flex; gap:12px; flex-wrap:wrap; }
        a.btn { display:inline-flex; align-items:center; gap:8px; padding:11px 24px;
                border-radius:9999px; font-weight:700; font-size:0.88rem;
                text-decoration:none; transition:all 0.2s; }
        a.primary { background:linear-gradient(135deg,#00A8FF,#00D4AA); color:#fff; }
        a.primary:hover { box-shadow:0 0 20px rgba(0,168,255,0.4); transform:translateY(-1px); }
        a.outline { border:2px solid #00A8FF; color:#00A8FF; }
        a.outline:hover { background:#00A8FF; color:#fff; }
        hr { border:0; border-top:1px solid rgba(255,255,255,0.06); margin:20px 0; }
    </style>
</head>
<body>
<div class="box">
    <div class="logo">🤖 AI-<span>Solutions</span></div>
    <h1>Database Migration Check</h1>
    <p class="sub">Admin Portal — Schema Verification Tool</p>

    <div class="status-banner <?= $allGood ? 'banner-ok' : 'banner-err' ?>">
        <?= $allGood
            ? '✅ All checks passed — database schema is correct.'
            : '❌ Issues detected — see details below.' ?>
    </div>

    <?php foreach ($messages as $msg): ?>
        <div class="msg ok"><?= $msg ?></div>
    <?php endforeach; ?>

    <?php foreach ($errors as $err): ?>
        <div class="msg err"><?= $err ?></div>
    <?php endforeach; ?>

    <?php if ($allGood): ?>
        <div class="warn">
            ⚠️ Migration verified. You can safely <strong>delete this file</strong>
            (<code>admin/db_migrate.php</code>) now.
            Login credentials: <strong>admin@ai-solutions.co.uk</strong> / <strong>Admin@1234</strong>
        </div>
    <?php endif; ?>

    <hr>
    <div class="actions">
        <a href="login.php" class="btn primary">→ Go to Login</a>
        <a href="register.php" class="btn outline">Register Account</a>
    </div>
</div>
</body>
</html>
