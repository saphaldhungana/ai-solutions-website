<?php
require_once 'includes/auth.php';

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $reg = $pdo->prepare('SELECT event_id FROM event_registrations WHERE id = ?');
    $reg->execute([(int)$_GET['delete']]);
    $row = $reg->fetch();
    if ($row) {
        $pdo->prepare('DELETE FROM event_registrations WHERE id = ?')->execute([(int)$_GET['delete']]);
        $pdo->prepare('UPDATE events SET registered_count = GREATEST(0, registered_count - 1) WHERE id = ?')->execute([$row['event_id']]);
    }
    adminFlash('success', 'Registration deleted.');
    header('Location: event-registrations.php');
    exit;
}

$registrations = $pdo->query("
    SELECT r.*, e.title AS event_title
    FROM event_registrations r
    JOIN events e ON r.event_id = e.id
    ORDER BY r.registered_at DESC
")->fetchAll();

$adminPageTitle = 'Event Registrations';
$currentAdminPage = 'registrations';
require_once 'includes/header.php';
?>

<div class="admin-page-header">
    <div><h1 class="admin-page-title">Event Registrations</h1><p class="admin-page-subtitle"><?= count($registrations) ?> registrations</p></div>
</div>
<?php renderAdminFlash(); ?>

<div class="data-section">
    <div class="table-wrapper">
        <table class="data-table">
            <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Event</th><th>Company</th><th>Country</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($registrations as $r): ?>
                <tr>
                    <td><?= (int)$r['id'] ?></td>
                    <td><?= e($r['full_name']) ?></td>
                    <td><a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a></td>
                    <td><?= e($r['event_title']) ?></td>
                    <td><?= e($r['company'] ?: '—') ?></td>
                    <td><?= e($r['country']) ?></td>
                    <td><?= formatDate($r['registered_at'], 'd M Y') ?></td>
                    <td><a href="event-registrations.php?delete=<?= (int)$r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete registration?')"><i class="fa-solid fa-trash"></i></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
