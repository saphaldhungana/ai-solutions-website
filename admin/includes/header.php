<?php
/** Admin layout header */
$adminPageTitle = $adminPageTitle ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($adminPageTitle) ?> | AI-Solutions Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body class="admin-layout-body">

<header class="admin-header" role="banner">
    <div class="admin-header-left">
        <button class="admin-sidebar-toggle" id="adminSidebarToggle" aria-label="Toggle sidebar"><i class="fa-solid fa-bars"></i></button>
        <a href="../index.php" class="admin-brand">
            <img src="../images/logo.svg" alt="" width="28" height="28">
            <span class="admin-brand-name">AI-Solutions</span>
        </a>
        <span class="admin-panel-badge">Admin Panel</span>
    </div>
    <div class="admin-header-centre">
        <span class="admin-welcome-text">Welcome, <strong><?= $adminUsername ?></strong></span>
    </div>
    <div class="admin-header-right">
        <div class="admin-avatar"><?= e($adminInitials) ?></div>
        <div class="admin-header-user-info">
            <span class="admin-header-username"><?= $adminUsername ?></span>
            <span class="admin-header-email"><?= $adminEmail ?></span>
        </div>
        <a href="logout.php" class="admin-logout-link"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
    </div>
</header>

<div class="admin-layout">
    <?php require_once __DIR__ . '/sidebar.php'; ?>
    <main class="admin-main-content" role="main">
