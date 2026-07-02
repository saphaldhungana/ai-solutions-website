<?php
require_once 'includes/auth.php';

if (isset($_GET['approve']) && is_numeric($_GET['approve'])) {
    $pdo->prepare('UPDATE customer_feedback SET is_approved = 1 WHERE id = ?')->execute([(int)$_GET['approve']]);
    adminFlash('success', 'Feedback approved and now visible on the website.');
    header('Location: feedback.php');
    exit;
}
if (isset($_GET['reject']) && is_numeric($_GET['reject'])) {
    $pdo->prepare('DELETE FROM customer_feedback WHERE id = ?')->execute([(int)$_GET['reject']]);
    adminFlash('success', 'Feedback rejected and removed.');
    header('Location: feedback.php');
    exit;
}
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $pdo->prepare('DELETE FROM customer_feedback WHERE id = ?')->execute([(int)$_GET['delete']]);
    adminFlash('success', 'Feedback deleted.');
    header('Location: feedback.php');
    exit;
}

$feedback = $pdo->query('SELECT * FROM customer_feedback ORDER BY submitted_at DESC')->fetchAll();
$adminPageTitle = 'Customer Feedback';
$currentAdminPage = 'feedback';
require_once 'includes/header.php';
?>

<div class="admin-page-header">
    <div><h1 class="admin-page-title">Customer Feedback</h1><p class="admin-page-subtitle">Manage and approve customer reviews</p></div>
</div>
<?php renderAdminFlash(); ?>

<div class="data-section">
    <div class="table-wrapper">
        <table class="data-table">
            <thead><tr><th>#</th><th>Name</th><th>Company</th><th>Rating</th><th>Message</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($feedback as $fb): ?>
                <tr>
                    <td><?= (int)$fb['id'] ?></td>
                    <td><?= e($fb['full_name']) ?></td>
                    <td><?= e($fb['company_name'] ?: '—') ?></td>
                    <td><?= str_repeat('★', (int)$fb['rating']) ?></td>
                    <td style="max-width:250px"><?= e(truncate($fb['message'], 80)) ?></td>
                    <td><?= $fb['is_approved'] ? '<span class="badge-approved">Approved</span>' : '<span class="badge-pending">Pending</span>' ?></td>
                    <td><?= formatDate($fb['submitted_at'], 'd M Y') ?></td>
                    <td class="admin-actions">
                        <?php if (!$fb['is_approved']): ?>
                        <a href="feedback.php?approve=<?= (int)$fb['id'] ?>" class="btn btn-sm btn-primary" title="Approve"><i class="fa-solid fa-check"></i></a>
                        <a href="feedback.php?reject=<?= (int)$fb['id'] ?>" class="btn btn-sm btn-danger" title="Reject" onclick="return confirm('Reject this feedback?')"><i class="fa-solid fa-xmark"></i></a>
                        <?php else: ?>
                        <a href="feedback.php?delete=<?= (int)$fb['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
