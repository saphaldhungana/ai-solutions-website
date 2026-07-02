<?php
require_once 'includes/auth.php';

$categories = $pdo->query('SELECT id, name FROM article_categories ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $data = [
        trim($_POST['title'] ?? ''),
        trim($_POST['slug'] ?? ''),
        (int)($_POST['category_id'] ?? 0) ?: null,
        trim($_POST['summary'] ?? ''),
        trim($_POST['content'] ?? ''),
        trim($_POST['featured_image'] ?? ''),
        trim($_POST['author_name'] ?? ''),
        trim($_POST['author_role'] ?? ''),
        trim($_POST['published_at'] ?? date('Y-m-d')),
        (int)($_POST['read_time'] ?? 5),
        isset($_POST['is_featured']) ? 1 : 0,
        $_POST['status'] ?? 'published',
    ];

    if ($id > 0) {
        $pdo->prepare("UPDATE articles SET title=?, slug=?, category_id=?, summary=?, content=?, featured_image=?, author_name=?, author_role=?, published_at=?, read_time=?, is_featured=?, status=? WHERE id=?")
            ->execute([...$data, $id]);
        adminFlash('success', 'Article updated.');
    } else {
        $pdo->prepare("INSERT INTO articles (title, slug, category_id, summary, content, featured_image, author_name, author_role, published_at, read_time, is_featured, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)")
            ->execute($data);
        adminFlash('success', 'Article created.');
    }
    header('Location: articles.php');
    exit;
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $pdo->prepare('DELETE FROM articles WHERE id = ?')->execute([(int)$_GET['delete']]);
    adminFlash('success', 'Article deleted.');
    header('Location: articles.php');
    exit;
}

$edit = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM articles WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

$articles = $pdo->query("SELECT a.*, c.name AS category_name FROM articles a LEFT JOIN article_categories c ON a.category_id = c.id ORDER BY a.published_at DESC")->fetchAll();
$adminPageTitle = 'Articles';
$currentAdminPage = 'articles';
require_once 'includes/header.php';
?>

<div class="admin-page-header">
    <div><h1 class="admin-page-title">Articles</h1><p class="admin-page-subtitle">Manage blog content</p></div>
    <button class="btn btn-primary btn-sm" id="toggleArticleForm"><i class="fa-solid fa-plus"></i> <?= $edit ? 'Cancel Edit' : 'New Article' ?></button>
</div>
<?php renderAdminFlash(); ?>

<div class="admin-form-card" id="articleFormCard" style="<?= $edit ? '' : 'display:none' ?>">
    <h3><?= $edit ? 'Edit Article' : 'Create Article' ?></h3>
    <form method="POST" class="admin-form">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <div class="grid-2">
            <div class="form-group"><label>Title</label><input type="text" name="title" class="form-control" value="<?= e($edit['title'] ?? '') ?>" required></div>
            <div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" value="<?= e($edit['slug'] ?? '') ?>" required></div>
        </div>
        <div class="grid-2">
            <div class="form-group"><label>Category</label>
                <select name="category_id" class="form-control">
                    <option value="">None</option>
                    <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($edit['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label>Published Date</label><input type="date" name="published_at" class="form-control" value="<?= e($edit['published_at'] ?? date('Y-m-d')) ?>"></div>
        </div>
        <div class="form-group"><label>Summary</label><textarea name="summary" class="form-control" rows="2" required><?= e($edit['summary'] ?? '') ?></textarea></div>
        <div class="form-group"><label>Content (use ## for h2)</label><textarea name="content" class="form-control" rows="8" required><?= e($edit['content'] ?? '') ?></textarea></div>
        <div class="grid-2">
            <div class="form-group"><label>Featured Image URL</label><input type="url" name="featured_image" class="form-control" value="<?= e($edit['featured_image'] ?? '') ?>" required></div>
            <div class="form-group"><label>Author</label><input type="text" name="author_name" class="form-control" value="<?= e($edit['author_name'] ?? '') ?>" required></div>
        </div>
        <div class="grid-3">
            <div class="form-group"><label>Author Role</label><input type="text" name="author_role" class="form-control" value="<?= e($edit['author_role'] ?? '') ?>"></div>
            <div class="form-group"><label>Read Time (min)</label><input type="number" name="read_time" class="form-control" value="<?= (int)($edit['read_time'] ?? 5) ?>"></div>
            <div class="form-group"><label>Status</label>
                <select name="status" class="form-control">
                    <option value="published" <?= ($edit['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= ($edit['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select>
            </div>
        </div>
        <label class="checkbox-label"><input type="checkbox" name="is_featured" <?= !empty($edit['is_featured']) ? 'checked' : '' ?>> Featured article</label>
        <button type="submit" class="btn btn-primary"><?= $edit ? 'Update' : 'Create' ?> Article</button>
    </form>
</div>

<div class="data-section">
    <div class="table-wrapper">
        <table class="data-table">
            <thead><tr><th>Title</th><th>Category</th><th>Author</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($articles as $a): ?>
                <tr>
                    <td><?= e(truncate($a['title'], 40)) ?></td>
                    <td><?= e($a['category_name'] ?? '—') ?></td>
                    <td><?= e($a['author_name']) ?></td>
                    <td><?= formatDate($a['published_at']) ?></td>
                    <td><span class="badge-<?= $a['status'] === 'published' ? 'approved' : 'pending' ?>"><?= e($a['status']) ?></span></td>
                    <td class="admin-actions">
                        <a href="articles.php?edit=<?= (int)$a['id'] ?>" class="btn btn-sm"><i class="fa-solid fa-pen"></i></a>
                        <a href="articles.php?delete=<?= (int)$a['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
