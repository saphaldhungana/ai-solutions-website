<?php
$currentAdminPage = $currentAdminPage ?? 'dashboard';
$navItems = [
    ['dashboard.php', 'fa-gauge-high', 'Dashboard', 'dashboard'],
    ['inquiries.php', 'fa-inbox', 'Inquiries', 'inquiries'],
    ['feedback.php', 'fa-star', 'Feedback', 'feedback'],
    ['event-registrations.php', 'fa-calendar-check', 'Event Registrations', 'registrations'],
    ['articles.php', 'fa-newspaper', 'Articles', 'articles'],
    ['events.php', 'fa-calendar-days', 'Events', 'events'],
    ['gallery.php', 'fa-images', 'Gallery', 'gallery'],
    ['case-studies.php', 'fa-briefcase', 'Case Studies', 'case-studies'],
    ['solutions.php', 'fa-cubes', 'Solutions', 'solutions'],
];
?>
<aside class="admin-sidebar" id="adminSidebar">
    <nav class="admin-sidebar-nav">
        <?php foreach ($navItems as [$href, $icon, $label, $key]): ?>
        <a href="<?= $href ?>" class="admin-nav-link <?= $currentAdminPage === $key ? 'active' : '' ?>">
            <i class="fa-solid <?= $icon ?>"></i>
            <span><?= $label ?></span>
        </a>
        <?php endforeach; ?>
    </nav>
    <div class="admin-sidebar-footer">
        <a href="../index.php" class="admin-nav-link"><i class="fa-solid fa-arrow-up-right-from-square"></i><span>View Public Site</span></a>
    </div>
</aside>
