<?php
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $category = $_POST['category'] ?? 'conferences';
    $caption = trim($_POST['caption'] ?? '');
    $event_date = $_POST['event_date'] ?: null;
    $image_url = trim($_POST['image_url'] ?? '');

    // Handle file upload
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $uploadedPath = handleFileUpload($_FILES['image_file']);
        if ($uploadedPath) {
            $image_url = '/AI Solutions' . $uploadedPath; // Prefix with project folder
        }
    }

    if ($id > 0) {
        $pdo->prepare("UPDATE gallery SET title=?, image_url=?, category=?, caption=?, event_date=? WHERE id=?")->execute([$title, $image_url, $category, $caption, $event_date, $id]);
        adminFlash('success', 'Gallery item updated professionally.');
    } else {
        $pdo->prepare("INSERT INTO gallery (title, image_url, category, caption, event_date) VALUES (?,?,?,?,?)")->execute([$title, $image_url, $category, $caption, $event_date]);
        adminFlash('success', 'Gallery item added successfully.');
    }
    header('Location: gallery.php');
    exit;
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $pdo->prepare('DELETE FROM gallery WHERE id = ?')->execute([(int)$_GET['delete']]);
    adminFlash('success', 'Gallery item removed.');
    header('Location: gallery.php');
    exit;
}

$edit = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM gallery WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

$items = $pdo->query('SELECT * FROM gallery ORDER BY event_date DESC')->fetchAll();
$adminPageTitle = 'Gallery';
$currentAdminPage = 'gallery';
require_once 'includes/header.php';
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Photo Gallery Hub</h1>
        <p class="admin-page-subtitle">Manage your visual story and community engagement moments.</p>
    </div>
    <button class="btn btn-primary btn-sm" id="toggleGalleryForm"><i class="fa-solid fa-plus"></i> Add Image</button>
</div>

<?php renderAdminFlash(); ?>

<div class="admin-form-card" id="galleryFormCard" style="<?= $edit ? '' : 'display:none' ?>">
    <div class="card-header"><h3 style="margin:0"><?= $edit ? 'Edit Image Detail' : 'Add New Gallery Moment' ?></h3></div>
    <form method="POST" enctype="multipart/form-data" class="admin-form">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        
        <?php if ($edit && !empty($edit['image_url'])): ?>
        <div class="form-group" style="margin-bottom:20px">
            <label>Current Preview</label>
            <div style="width:100%;max-width:300px;border-radius:10px;overflow:hidden;border:1px solid rgba(255,255,255,0.1)">
                <img src="<?= e($edit['image_url']) ?>" alt="Preview" style="width:100%;height:auto;display:block">
            </div>
        </div>
        <?php endif; ?>

        <div class="grid-2">
            <div class="form-group">
                <label>Moment Title</label>
                <input type="text" name="title" class="form-control" value="<?= e($edit['title'] ?? '') ?>" required placeholder="e.g. AI Summit Opening">
            </div>
            <div class="form-group">
                <label>Category</label>
                <select name="category" class="form-control">
                    <?php foreach (['conferences','workshops','exhibitions','launches','innovation'] as $cat): ?>
                    <option value="<?= $cat ?>" <?= ($edit['category'] ?? '') === $cat ? 'selected' : '' ?>><?= ucfirst($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Image Resource</label>
            <div class="upload-split" style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start">
                <div>
                    <p style="font-size:0.8rem;color:var(--text-muted);margin-bottom:8px">Upload local file</p>
                    <input type="file" name="image_file" class="form-control" accept="image/*">
                </div>
                <div>
                    <p style="font-size:0.8rem;color:var(--text-muted);margin-bottom:8px">OR link external URL</p>
                    <input type="url" name="image_url" class="form-control" value="<?= e($edit['image_url'] ?? '') ?>" placeholder="https://images.unsplash.com/...">
                </div>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Event Date</label>
                <input type="date" name="event_date" class="form-control" value="<?= e($edit['event_date'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Short Caption</label>
                <input type="text" name="caption" class="form-control" value="<?= e($edit['caption'] ?? '') ?>" placeholder="A brief description of the scene">
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:10px">
            <button type="submit" class="btn btn-primary"><?= $edit ? 'Save Changes' : 'Publish to Gallery' ?></button>
            <?php if ($edit): ?>
            <a href="gallery.php" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="admin-gallery-grid">
    <?php if (empty($items)): ?>
    <div style="grid-column:1/-1;padding:60px;text-align:center;background:var(--dark-secondary);border-radius:15px">
        <i class="fa-solid fa-camera-retro" style="font-size:3rem;color:rgba(255,255,255,0.1);margin-bottom:20px"></i>
        <p style="color:var(--text-muted)">The gallery is currently waiting for its first moment.</p>
    </div>
    <?php endif; ?>

    <?php foreach ($items as $item): ?>
    <div class="admin-gallery-item">
        <div class="admin-gallery-preview">
            <img src="<?= e($item['image_url']) ?>" alt="<?= e($item['title']) ?>">
            <span class="gallery-badge"><?= e($item['category']) ?></span>
        </div>
        <div class="admin-gallery-meta">
            <div style="flex:1">
                <h4 style="margin:0 0 5px;font-size:1rem"><?= e(truncate($item['title'], 35)) ?></h4>
                <p style="font-size:0.8rem;color:var(--text-muted);margin:0">
                    <i class="fa-regular fa-calendar"></i> <?= $item['event_date'] ? formatDate($item['event_date'], 'M Y') : 'No Date' ?>
                </p>
            </div>
            <div class="admin-actions">
                <a href="gallery.php?edit=<?= (int)$item['id'] ?>" class="btn btn-sm" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                <a href="gallery.php?delete=<?= (int)$item['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Archive this moment from the gallery?')" title="Delete"><i class="fa-solid fa-trash-can"></i></a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<style>
.admin-gallery-preview { position: relative; border-radius: 12px 12px 0 0; overflow: hidden; aspect-ratio: 16/9; background: #eee; }
.admin-gallery-preview img { width: 100%; height: 100%; object-fit: cover; }
.gallery-badge { position: absolute; top: 10px; right: 10px; background: var(--accent-blue); color: white; padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; }
.admin-gallery-meta { padding: 15px; background: #fff; border-radius: 0 0 12px 12px; display: flex; align-items: center; justify-content: space-between; gap: 15px; border-top: 1px solid #eee; }
.admin-gallery-item { background: #fff; border: 1px solid #e1e9f0; border-radius: 12px; transition: var(--transition); box-shadow: 0 2px 10px rgba(0,0,0,0.03); }
.admin-gallery-item:hover { transform: translateY(-5px); border-color: var(--accent-blue); box-shadow: 0 10px 25px rgba(0,168,255,0.1); }
.admin-gallery-meta h4 { color: var(--dark-primary); }
</style>

<?php require_once 'includes/footer.php'; ?>
