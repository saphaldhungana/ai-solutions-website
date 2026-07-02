<?php
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $data = [
        trim($_POST['title'] ?? ''),
        trim($_POST['slug'] ?? ''),
        trim($_POST['short_description'] ?? ''),
        trim($_POST['icon_class'] ?? 'fa-solid fa-microchip'),
        trim($_POST['hero_title'] ?? ''),
        trim($_POST['hero_subtitle'] ?? ''),
        trim($_POST['overview'] ?? ''),
        trim($_POST['features'] ?? '[]'),
        trim($_POST['benefits'] ?? '[]'),
        trim($_POST['implementation_process'] ?? '[]'),
        trim($_POST['industries_served'] ?? '[]'),
        trim($_POST['success_metrics'] ?? '[]'),
        trim($_POST['client_outcomes'] ?? '[]'),
        trim($_POST['image_url'] ?? ''),
        (int)($_POST['sort_order'] ?? 0),
        $_POST['status'] ?? 'published',
    ];
    if ($id > 0) {
        $pdo->prepare("UPDATE software_solutions SET title=?, slug=?, short_description=?, icon_class=?, hero_title=?, hero_subtitle=?, overview=?, features=?, benefits=?, implementation_process=?, industries_served=?, success_metrics=?, client_outcomes=?, image_url=?, sort_order=?, status=? WHERE id=?")->execute([...$data, $id]);
        adminFlash('success', 'Solution updated.');
    } else {
        $pdo->prepare("INSERT INTO software_solutions (title, slug, short_description, icon_class, hero_title, hero_subtitle, overview, features, benefits, implementation_process, industries_served, success_metrics, client_outcomes, image_url, sort_order, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")->execute($data);
        adminFlash('success', 'Solution created.');
    }
    header('Location: solutions.php');
    exit;
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $pdo->prepare('DELETE FROM software_solutions WHERE id = ?')->execute([(int)$_GET['delete']]);
    adminFlash('success', 'Solution deleted.');
    header('Location: solutions.php');
    exit;
}

$edit = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM software_solutions WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

$solutions = $pdo->query('SELECT * FROM software_solutions ORDER BY sort_order ASC')->fetchAll();
$adminPageTitle = 'Software Solutions';
$currentAdminPage = 'solutions';
require_once 'includes/header.php';
?>

<div class="admin-page-header">
    <div><h1 class="admin-page-title">Software Solutions</h1></div>
    <button class="btn btn-primary btn-sm" id="toggleSolutionForm"><i class="fa-solid fa-plus"></i> New Solution</button>
</div>
<?php renderAdminFlash(); ?>

<div class="admin-form-card" id="solutionFormCard" style="<?= $edit ? '' : 'display:none' ?>">
    <form method="POST" class="admin-form">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <div class="grid-2">
            <div class="form-group"><label>Title</label><input type="text" name="title" class="form-control" value="<?= e($edit['title'] ?? '') ?>" required></div>
            <div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" value="<?= e($edit['slug'] ?? '') ?>" required></div>
        </div>
        <div class="form-group"><label>Short Description</label><textarea name="short_description" class="form-control" rows="2" required><?= e($edit['short_description'] ?? '') ?></textarea></div>
        <div class="grid-2">
            <div class="form-group"><label>Icon Class</label><input type="text" name="icon_class" class="form-control" value="<?= e($edit['icon_class'] ?? 'fa-solid fa-microchip') ?>"></div>
            <div class="form-group"><label>Sort Order</label><input type="number" name="sort_order" class="form-control" value="<?= (int)($edit['sort_order'] ?? 0) ?>"></div>
        </div>
        <div class="form-group"><label>Hero Title</label><input type="text" name="hero_title" class="form-control" value="<?= e($edit['hero_title'] ?? '') ?>"></div>
        <div class="form-group"><label>Hero Subtitle</label><textarea name="hero_subtitle" class="form-control" rows="2"><?= e($edit['hero_subtitle'] ?? '') ?></textarea></div>
        <div class="form-group"><label>Overview</label><textarea name="overview" class="form-control" rows="3"><?= e($edit['overview'] ?? '') ?></textarea></div>
        <div class="form-group"><label>Features (JSON array)</label><textarea name="features" class="form-control" rows="2"><?= e($edit['features'] ?? '[]') ?></textarea></div>
        <div class="form-group"><label>Benefits (JSON array)</label><textarea name="benefits" class="form-control" rows="2"><?= e($edit['benefits'] ?? '[]') ?></textarea></div>
        <div class="form-group"><label>Image URL</label><input type="url" name="image_url" class="form-control" value="<?= e($edit['image_url'] ?? '') ?>"></div>
        <div class="form-group"><label>Status</label>
            <select name="status" class="form-control">
                <option value="published" <?= ($edit['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                <option value="draft" <?= ($edit['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary"><?= $edit ? 'Update' : 'Create' ?></button>
    </form>
</div>

<div class="data-section">
    <table class="data-table">
        <thead><tr><th>Title</th><th>Slug</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($solutions as $s): ?>
            <tr>
                <td><?= e($s['title']) ?></td>
                <td><?= e($s['slug']) ?></td>
                <td><?= (int)$s['sort_order'] ?></td>
                <td><?= e($s['status']) ?></td>
                <td class="admin-actions">
                    <a href="../solution.php?slug=<?= e($s['slug']) ?>" class="btn btn-sm" target="_blank"><i class="fa-solid fa-external-link"></i></a>
                    <a href="solutions.php?edit=<?= (int)$s['id'] ?>" class="btn btn-sm"><i class="fa-solid fa-pen"></i></a>
                    <a href="solutions.php?delete=<?= (int)$s['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
