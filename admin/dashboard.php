<?php
/**
 * File: admin/dashboard.php
 * Purpose: Main admin dashboard with statistics and charts
 */
require_once 'includes/auth.php';

$stats = [
    'inquiries'    => (int) $pdo->query('SELECT COUNT(*) FROM inquiries')->fetchColumn(),
    'feedback'     => (int) $pdo->query('SELECT COUNT(*) FROM customer_feedback')->fetchColumn(),
    'pending_fb'   => (int) $pdo->query('SELECT COUNT(*) FROM customer_feedback WHERE is_approved = 0')->fetchColumn(),
    'registrations'=> (int) $pdo->query('SELECT COUNT(*) FROM event_registrations')->fetchColumn(),
    'articles'     => (int) $pdo->query('SELECT COUNT(*) FROM articles')->fetchColumn(),
    'events'       => (int) $pdo->query('SELECT COUNT(*) FROM events WHERE status = "upcoming"')->fetchColumn(),
];

$monthlyInquiries = $pdo->query("
    SELECT DATE_FORMAT(submitted_at, '%Y-%m') AS month, COUNT(*) AS cnt
    FROM inquiries GROUP BY month ORDER BY month DESC LIMIT 6
")->fetchAll();
$monthlyInquiries = array_reverse($monthlyInquiries);

$recentActivity = [];
$inq = $pdo->query("SELECT 'inquiry' AS type, full_name AS title, submitted_at AS ts FROM inquiries ORDER BY submitted_at DESC LIMIT 3")->fetchAll();
$fb  = $pdo->query("SELECT 'feedback' AS type, full_name AS title, submitted_at AS ts FROM customer_feedback ORDER BY submitted_at DESC LIMIT 3")->fetchAll();
$reg = $pdo->query("SELECT 'registration' AS type, full_name AS title, registered_at AS ts FROM event_registrations ORDER BY registered_at DESC LIMIT 3")->fetchAll();
$recentActivity = array_merge($inq, $fb, $reg);
usort($recentActivity, fn($a, $b) => strtotime($b['ts']) - strtotime($a['ts']));
$recentActivity = array_slice($recentActivity, 0, 8);

$adminPageTitle = 'Dashboard';
$currentAdminPage = 'dashboard';
require_once 'includes/header.php';
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Dashboard Overview</h1>
        <p class="admin-page-subtitle">Real-time statistics and recent activity across AI-Solutions</p>
    </div>
    <div class="admin-page-meta"><i class="fa-regular fa-calendar-days"></i> <?= date('l, d F Y') ?></div>
</div>

<?php renderAdminFlash(); ?>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon stat-icon--blue"><i class="fa-solid fa-inbox"></i></div><div class="stat-text"><div class="stat-number"><?= $stats['inquiries'] ?></div><div class="stat-label">Customer Inquiries</div></div></div>
    <div class="stat-card"><div class="stat-icon stat-icon--teal"><i class="fa-solid fa-star"></i></div><div class="stat-text"><div class="stat-number"><?= $stats['feedback'] ?></div><div class="stat-label">Total Feedback</div></div></div>
    <div class="stat-card"><div class="stat-icon stat-icon--orange"><i class="fa-solid fa-clock"></i></div><div class="stat-text"><div class="stat-number"><?= $stats['pending_fb'] ?></div><div class="stat-label">Pending Approval</div></div></div>
    <div class="stat-card"><div class="stat-icon stat-icon--purple"><i class="fa-solid fa-calendar-check"></i></div><div class="stat-text"><div class="stat-number"><?= $stats['registrations'] ?></div><div class="stat-label">Event Registrations</div></div></div>
</div>

<div class="admin-charts-grid">
    <div class="admin-chart-card">
        <h3>Inquiries (Last 6 Months)</h3>
        <canvas id="inquiriesChart" height="200"></canvas>
    </div>
    <div class="admin-chart-card">
        <h3>Content Overview</h3>
        <canvas id="contentChart" height="200"></canvas>
    </div>
</div>

<div class="data-section">
    <div class="data-section-header">
        <h2 class="data-section-title"><i class="fa-solid fa-clock-rotate-left"></i> Recent Activity</h2>
    </div>
    <div class="activity-feed">
        <?php foreach ($recentActivity as $act):
            $icons = ['inquiry' => 'fa-inbox', 'feedback' => 'fa-star', 'registration' => 'fa-calendar'];
            $colors = ['inquiry' => 'blue', 'feedback' => 'teal', 'registration' => 'purple'];
        ?>
        <div class="activity-item">
            <div class="activity-icon activity-icon--<?= $colors[$act['type']] ?? 'blue' ?>"><i class="fa-solid <?= $icons[$act['type']] ?? 'fa-circle' ?>"></i></div>
            <div class="activity-text">
                <strong><?= e($act['title']) ?></strong>
                <span>New <?= e($act['type']) ?></span>
            </div>
            <time><?= formatDate($act['ts'], 'd M Y, H:i') ?></time>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const months = <?= json_encode(array_column($monthlyInquiries, 'month')) ?>;
    const counts = <?= json_encode(array_map('intval', array_column($monthlyInquiries, 'cnt'))) ?>;

    new Chart(document.getElementById('inquiriesChart'), {
        type: 'line',
        data: {
            labels: months.map(m => { const d = new Date(m + '-01'); return d.toLocaleDateString('en-GB', {month:'short', year:'2-digit'}); }),
            datasets: [{ label: 'Inquiries', data: counts, borderColor: '#00A8FF', backgroundColor: 'rgba(0,168,255,0.1)', fill: true, tension: 0.4 }]
        },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
    });

    new Chart(document.getElementById('contentChart'), {
        type: 'doughnut',
        data: {
            labels: ['Articles', 'Events', 'Case Studies', 'Solutions'],
            datasets: [{ data: [
                <?= (int)$stats['articles'] ?>,
                <?= (int)$stats['events'] ?>,
                <?= (int)$pdo->query('SELECT COUNT(*) FROM case_studies')->fetchColumn() ?>,
                <?= (int)$pdo->query('SELECT COUNT(*) FROM software_solutions')->fetchColumn() ?>
            ], backgroundColor: ['#00A8FF','#00D4AA','#7C3AED','#F59E0B'] }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
