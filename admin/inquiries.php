<?php
require_once 'includes/auth.php';

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $pdo->prepare('DELETE FROM inquiries WHERE id = ?')->execute([(int)$_GET['delete']]);
    adminFlash('success', 'Inquiry deleted successfully.');
    header('Location: inquiries.php');
    exit;
}

$inquiries = $pdo->query('SELECT * FROM inquiries ORDER BY submitted_at DESC')->fetchAll();
$adminPageTitle = 'Customer Inquiries';
$currentAdminPage = 'inquiries';
require_once 'includes/header.php';
?>

<div class="admin-page-header">
    <div><h1 class="admin-page-title">Customer Inquiries</h1><p class="admin-page-subtitle"><?= count($inquiries) ?> total submissions</p></div>
    <button class="btn btn-sm admin-export-btn" id="exportCsvBtn"><i class="fa-solid fa-file-export"></i> Export CSV</button>
</div>
<?php renderAdminFlash(); ?>

<div class="data-section">
    <div class="table-wrapper">
        <table class="data-table" id="inquiriesTable">
            <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Company</th><th>Country</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (empty($inquiries)): ?>
                <tr><td colspan="7" class="table-empty-state">No inquiries yet.</td></tr>
            <?php else: foreach ($inquiries as $row): ?>
                <tr>
                    <td><?= (int)$row['id'] ?></td>
                    <td><?= e($row['full_name']) ?></td>
                    <td><a href="mailto:<?= e($row['email']) ?>"><?= e($row['email']) ?></a></td>
                    <td><?= e($row['company_name']) ?></td>
                    <td><span class="country-badge"><?= e($row['country']) ?></span></td>
                    <td><?= formatDate($row['submitted_at'], 'd M Y') ?></td>
                    <td class="admin-actions">
                        <button class="view-btn btn btn-sm" data-detail="<?= e($row['job_details']) ?>" data-phone="<?= e($row['phone']) ?>"><i class="fa-solid fa-eye"></i></button>
                        <a href="inquiries.php?delete=<?= (int)$row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this inquiry?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="detailModal" class="admin-modal" style="display:none">
    <div class="admin-modal-content">
        <button class="admin-modal-close"><i class="fa-solid fa-xmark"></i></button>
        <h3>Inquiry Details</h3>
        <p id="modalPhone"></p>
        <p id="modalDetail" class="text-muted"></p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
