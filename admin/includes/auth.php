<?php
/**
 * File: admin/includes/auth.php
 * Purpose: Admin authentication guard
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("X-XSS-Protection: 1; mode=block");

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/functions.php';

$adminUsername = e($_SESSION['admin_username'] ?? 'Admin');
$adminEmail    = e($_SESSION['admin_email'] ?? '');
$adminInitials = getInitials($_SESSION['admin_username'] ?? 'Admin');

function adminFlash(string $type, string $message): void {
    $_SESSION['admin_flash'] = ['type' => $type, 'message' => $message];
}

function renderAdminFlash(): void {
    if (empty($_SESSION['admin_flash'])) return;
    $flash = $_SESSION['admin_flash'];
    unset($_SESSION['admin_flash']);
    $class = $flash['type'] === 'success' ? 'alert-success' : 'alert-error';
    echo '<div class="alert ' . $class . ' admin-flash"><i class="fa-solid fa-circle-' . ($flash['type'] === 'success' ? 'check' : 'exclamation') . '"></i> ' . e($flash['message']) . '</div>';
}
