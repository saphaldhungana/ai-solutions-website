<?php
/**
 * File: event-register.php
 * Purpose: Event interest registration form
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';

$slug = trim($_GET['slug'] ?? '');
if ($slug === '') {
    header('Location: events.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM events WHERE slug = ? AND status = 'upcoming' LIMIT 1");
$stmt->execute([$slug]);
$event = $stmt->fetch();

if (!$event) {
    header('Location: events.php');
    exit;
}

$success = false;
$errors = [];
$form = ['full_name' => '', 'email' => '', 'phone' => '', 'company' => '', 'country' => '', 'job_title' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $val) {
        $form[$key] = htmlspecialchars(strip_tags(trim($_POST[$key] ?? '')));
    }

    if (strlen($form['full_name']) < 2) $errors['full_name'] = 'Full name is required.';
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'A valid email is required.';
    if (!preg_match('/^[\d\s\+\-\(\)]{7,15}$/', $form['phone'])) $errors['phone'] = 'A valid phone number is required.';
    if ($form['country'] === '') $errors['country'] = 'Please select a country.';

    if (empty($errors)) {
        $dup = $pdo->prepare("SELECT id FROM event_registrations WHERE event_id = ? AND email = ?");
        $dup->execute([$event['id'], $form['email']]);
        if ($dup->fetch()) {
            $errors['email'] = 'You are already registered for this event.';
        } elseif ($event['registered_count'] >= $event['capacity']) {
            $errors['capacity'] = 'This event has reached maximum capacity.';
        } else {
            try {
                $ins = $pdo->prepare("INSERT INTO event_registrations (event_id, full_name, email, phone, company, country, job_title) VALUES (?,?,?,?,?,?,?)");
                $ins->execute([$event['id'], $form['full_name'], $form['email'], $form['phone'], $form['company'], $form['country'], $form['job_title']]);
                $pdo->prepare("UPDATE events SET registered_count = registered_count + 1 WHERE id = ?")->execute([$event['id']]);
                $success = true;
                $form = array_map(fn() => '', $form);
                $event['registered_count']++;
            } catch (PDOException $e) {
                error_log('Event registration error: ' . $e->getMessage());
                $errors['db'] = 'Registration failed. Please try again.';
            }
        }
    }
}

$spotsLeft = max(0, $event['capacity'] - $event['registered_count']);
$pageTitle = 'Register — ' . $event['title'];
$currentPage = 'events';
require_once 'includes/header.php';
?>

<section class="page-hero" style="padding-bottom:60px">
    <div class="container animate-on-scroll">
        <a href="events.php" class="breadcrumb-link light"><i class="fa-solid fa-arrow-left"></i> Back to Events</a>
        <h1>Register Your <span class="text-gradient">Interest</span></h1>
        <p style="max-width:700px;margin:20px auto 0;color:rgba(255,255,255,0.7)"><?= e($event['title']) ?></p>
    </div>
</section>

<section class="section">
    <div class="container grid-2">
        <div class="animate-on-scroll">
            <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check" style="margin-right:10px"></i>
                Thank you! Your registration has been confirmed. We will send event details to your email shortly.
            </div>
            <?php else: ?>
            <?php if (isset($errors['db']) || isset($errors['capacity'])): ?>
            <div class="alert alert-error"><?= e($errors['db'] ?? $errors['capacity']) ?></div>
            <?php endif; ?>

            <form method="POST" action="event-register.php?slug=<?= e($slug) ?>" id="eventRegisterForm" novalidate>
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" class="form-control <?= isset($errors['full_name']) ? 'error' : '' ?>" value="<?= e($form['full_name']) ?>" required>
                    <?php if (isset($errors['full_name'])): ?><span class="form-error-msg" style="display:block"><?= e($errors['full_name']) ?></span><?php endif; ?>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" class="form-control <?= isset($errors['email']) ? 'error' : '' ?>" value="<?= e($form['email']) ?>" required>
                        <?php if (isset($errors['email'])): ?><span class="form-error-msg" style="display:block"><?= e($errors['email']) ?></span><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" class="form-control <?= isset($errors['phone']) ? 'error' : '' ?>" value="<?= e($form['phone']) ?>" required>
                        <?php if (isset($errors['phone'])): ?><span class="form-error-msg" style="display:block"><?= e($errors['phone']) ?></span><?php endif; ?>
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="company">Company</label>
                        <input type="text" id="company" name="company" class="form-control" value="<?= e($form['company']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="job_title">Job Title</label>
                        <input type="text" id="job_title" name="job_title" class="form-control" value="<?= e($form['job_title']) ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label for="country">Country *</label>
                    <select id="country" name="country" class="form-control <?= isset($errors['country']) ? 'error' : '' ?>" required>
                        <option value="">Select a country...</option>
                        <?php
                        $countries = ['United Kingdom','Ireland','United States','Canada','Australia','Germany','France','India','Singapore','UAE'];
                        foreach ($countries as $c) {
                            $sel = $form['country'] === $c ? 'selected' : '';
                            echo "<option value=\"" . e($c) . "\" $sel>" . e($c) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="width:100%">Confirm Registration</button>
            </form>
            <?php endif; ?>
        </div>

        <div class="animate-on-scroll delay-2">
            <div class="card" style="padding:0;overflow:hidden;margin-bottom:24px">
                <?php if ($event['image_url']): ?>
                <img src="<?= e($event['image_url']) ?>" alt="<?= e($event['title']) ?>" style="width:100%;height:200px;object-fit:cover">
                <?php endif; ?>
                <div style="padding:30px">
                    <h3><?= e($event['title']) ?></h3>
                    <p class="text-muted" style="margin:15px 0"><i class="fa-regular fa-calendar" style="color:var(--accent-blue);margin-right:8px"></i><?= formatDate($event['event_date'], 'l, d F Y') ?></p>
                    <p class="text-muted" style="margin-bottom:15px"><i class="fa-solid fa-location-dot" style="color:var(--accent-blue);margin-right:8px"></i><?= e($event['location']) ?></p>
                    <p class="text-muted"><?= e($event['description']) ?></p>
                    <div class="capacity-bar" style="margin-top:20px">
                        <div class="capacity-fill" style="width:<?= min(100, round(($event['registered_count'] / $event['capacity']) * 100)) ?>%"></div>
                    </div>
                    <p style="margin-top:10px;font-size:0.85rem" class="text-muted">
                        <strong><?= $spotsLeft ?></strong> of <?= (int)$event['capacity'] ?> places remaining
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
