<?php
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $data = [
        trim($_POST['title'] ?? ''),
        trim($_POST['slug'] ?? ''),
        trim($_POST['client_name'] ?? ''),
        trim($_POST['industry'] ?? ''),
        trim($_POST['featured_image'] ?? ''),
        trim($_POST['problem_statement'] ?? ''),
        trim($_POST['proposed_solution'] ?? ''),
        trim($_POST['development_process'] ?? ''),
        trim($_POST['technologies_used'] ?? ''),
        trim($_POST['measurable_results'] ?? ''),
        trim($_POST['client_feedback'] ?? ''),
        trim($_POST['success_metrics'] ?? '[]'),
        (int)($_POST['client_since'] ?? 0) ?: null,
        isset($_POST['is_featured']) ? 1 : 0,
        $_POST['status'] ?? 'published',
    ];
    if ($id > 0) {
        $pdo->prepare("UPDATE case_studies SET title=?, slug=?, client_name=?, industry=?, featured_image=?, problem_statement=?, proposed_solution=?, development_process=?, technologies_used=?, measurable_results=?, client_feedback=?, success_metrics=?, client_since=?, is_featured=?, status=? WHERE id=?")->execute([...$data, $id]);
        adminFlash('success', 'Case study updated.');
    } else {
        $pdo->prepare("INSERT INTO case_studies (title, slug, client_name, industry, featured_image, problem_statement, proposed_solution, development_process, technologies_used, measurable_results, client_feedback, success_metrics, client_since, is_featured, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")->execute($data);
        adminFlash('success', 'Case study created.');
    }
    header('Location: case-studies.php');
    exit;
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $pdo->prepare('DELETE FROM case_studies WHERE id = ?')->execute([(int)$_GET['delete']]);
    adminFlash('success', 'Case study deleted.');
    header('Location: case-studies.php');
    exit;
}

$edit = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM case_studies WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

$studies = $pdo->query('SELECT * FROM case_studies ORDER BY created_at DESC')->fetchAll();
$adminPageTitle = 'Case Studies';
$currentAdminPage = 'case-studies';
require_once 'includes/header.php';
?>

<div class="admin-page-header">
    <div><h1 class="admin-page-title">Case Studies</h1></div>
    <button class="btn btn-primary btn-sm" id="toggleCaseForm"><i class="fa-solid fa-plus"></i> New Case Study</button>
</div>
<?php renderAdminFlash(); ?>

<div class="admin-form-card" id="caseFormCard" style="<?= $edit ? '' : 'display:none' ?>">
    <form method="POST" class="admin-form">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <div class="grid-2">
            <div class="form-group"><label>Title</label><input type="text" name="title" class="form-control" value="<?= e($edit['title'] ?? '') ?>" required></div>
            <div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" value="<?= e($edit['slug'] ?? '') ?>" required></div>
        </div>
        <div class="grid-2">
            <div class="form-group"><label>Client Name</label><input type="text" name="client_name" class="form-control" value="<?= e($edit['client_name'] ?? '') ?>" required></div>
            <div class="form-group"><label>Industry</label><input type="text" name="industry" class="form-control" value="<?= e($edit['industry'] ?? '') ?>" required></div>
        </div>
        <div class="form-group"><label>Featured Image URL</label><input type="url" name="featured_image" class="form-control" value="<?= e($edit['featured_image'] ?? '') ?>" required></div>
        <div class="form-group"><label>Problem Statement</label><textarea name="problem_statement" class="form-control" rows="2" required><?= e($edit['problem_statement'] ?? '') ?></textarea></div>
        <div class="form-group"><label>Proposed Solution</label><textarea name="proposed_solution" class="form-control" rows="2" required><?= e($edit['proposed_solution'] ?? '') ?></textarea></div>
        <div class="form-group"><label>Development Process</label><textarea name="development_process" class="form-control" rows="2" required><?= e($edit['development_process'] ?? '') ?></textarea></div>
        <div class="form-group"><label>Technologies (comma-separated)</label><input type="text" name="technologies_used" class="form-control" value="<?= e($edit['technologies_used'] ?? '') ?>" required></div>
        <div class="form-group"><label>Measurable Results</label><textarea name="measurable_results" class="form-control" rows="2" required><?= e($edit['measurable_results'] ?? '') ?></textarea></div>
        <div class="form-group"><label>Client Feedback</label><textarea name="client_feedback" class="form-control" rows="2" required><?= e($edit['client_feedback'] ?? '') ?></textarea></div>
        <div class="form-group"><label>Success Metrics (JSON)</label><input type="text" name="success_metrics" class="form-control" value="<?= e($edit['success_metrics'] ?? '[]') ?>"></div>
        <div class="grid-2">
            <div class="form-group"><label>Client Since (year)</label><input type="number" name="client_since" class="form-control" value="<?= e($edit['client_since'] ?? '') ?>"></div>
            <div class="form-group"><label>Status</label>
                <select name="status" class="form-control">
                    <option value="published" <?= ($edit['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= ($edit['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select>
            </div>
        </div>
        <label class="checkbox-label"><input type="checkbox" name="is_featured" <?= !empty($edit['is_featured']) ? 'checked' : '' ?>> Featured</label>
        <button type="submit" class="btn btn-primary"><?= $edit ? 'Update' : 'Create' ?></button>
    </form>
</div>

<div class="data-section">
    <table class="data-table">
        <thead><tr><th>Client</th><th>Industry</th><th>Status</th><th>Featured</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($studies as $s): ?>
            <tr>
                <td><?= e($s['client_name']) ?></td>
                <td><?= e($s['industry']) ?></td>
                <td><?= e($s['status']) ?></td>
                <td><?= $s['is_featured'] ? 'Yes' : 'No' ?></td>
                <td class="admin-actions">
                    <a href="case-studies.php?edit=<?= (int)$s['id'] ?>" class="btn btn-sm"><i class="fa-solid fa-pen"></i></a>
                    <a href="case-studies.php?delete=<?= (int)$s['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
