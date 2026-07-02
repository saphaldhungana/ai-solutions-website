<?php
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $data = [
        trim($_POST['title'] ?? ''),
        trim($_POST['slug'] ?? ''),
        trim($_POST['description'] ?? ''),
        $_POST['event_date'] ?? '',
        trim($_POST['location'] ?? ''),
        trim($_POST['image_url'] ?? ''),
        (int)($_POST['capacity'] ?? 100),
        $_POST['status'] ?? 'upcoming',
    ];
    if ($id > 0) {
        $pdo->prepare("UPDATE events SET title=?, slug=?, description=?, event_date=?, location=?, image_url=?, capacity=?, status=? WHERE id=?")->execute([...$data, $id]);
        adminFlash('success', 'Event updated.');
    } else {
        $pdo->prepare("INSERT INTO events (title, slug, description, event_date, location, image_url, capacity, status) VALUES (?,?,?,?,?,?,?,?)")->execute($data);
        adminFlash('success', 'Event created.');
    }
    header('Location: events.php');
    exit;
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $pdo->prepare('DELETE FROM events WHERE id = ?')->execute([(int)$_GET['delete']]);
    adminFlash('success', 'Event deleted.');
    header('Location: events.php');
    exit;
}

$edit = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM events WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

$events = $pdo->query('SELECT * FROM events ORDER BY event_date DESC')->fetchAll();
$adminPageTitle = 'Events';
$currentAdminPage = 'events';
require_once 'includes/header.php';
?>

<div class="admin-page-header">
    <div><h1 class="admin-page-title">Events</h1></div>
    <button class="btn btn-primary btn-sm" id="toggleEventForm"><i class="fa-solid fa-plus"></i> New Event</button>
</div>
<?php renderAdminFlash(); ?>

<div class="admin-form-card" id="eventFormCard" style="<?= $edit ? '' : 'display:none' ?>">
    <form method="POST" class="admin-form">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <div class="grid-2">
            <div class="form-group"><label>Title</label><input type="text" name="title" class="form-control" value="<?= e($edit['title'] ?? '') ?>" required></div>
            <div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" value="<?= e($edit['slug'] ?? '') ?>" required></div>
        </div>
        <div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="3" required><?= e($edit['description'] ?? '') ?></textarea></div>
        <div class="grid-2">
            <div class="form-group"><label>Date</label><input type="date" name="event_date" class="form-control" value="<?= e($edit['event_date'] ?? '') ?>" required></div>
            <div class="form-group"><label>Location</label><input type="text" name="location" class="form-control" value="<?= e($edit['location'] ?? '') ?>" required></div>
        </div>
        <div class="grid-2">
            <div class="form-group"><label>Image URL</label><input type="url" name="image_url" class="form-control" value="<?= e($edit['image_url'] ?? '') ?>"></div>
            <div class="form-group"><label>Capacity</label><input type="number" name="capacity" class="form-control" value="<?= (int)($edit['capacity'] ?? 100) ?>"></div>
        </div>
        <div class="form-group"><label>Status</label>
            <select name="status" class="form-control">
                <?php foreach (['upcoming','past','cancelled'] as $s): ?>
                <option value="<?= $s ?>" <?= ($edit['status'] ?? 'upcoming') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary"><?= $edit ? 'Update' : 'Create' ?> Event</button>
    </form>
</div>

<div class="data-section">
    <table class="data-table">
        <thead><tr><th>Title</th><th>Date</th><th>Location</th><th>Registered</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($events as $e): ?>
            <tr>
                <td><?= e($e['title']) ?></td>
                <td><?= formatDate($e['event_date']) ?></td>
                <td><?= e(truncate($e['location'], 30)) ?></td>
                <td><?= (int)$e['registered_count'] ?>/<?= (int)$e['capacity'] ?></td>
                <td><?= e($e['status']) ?></td>
                <td class="admin-actions">
                    <a href="events.php?edit=<?= (int)$e['id'] ?>" class="btn btn-sm"><i class="fa-solid fa-pen"></i></a>
                    <a href="events.php?delete=<?= (int)$e['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
