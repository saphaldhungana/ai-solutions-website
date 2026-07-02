<?php
/** File: feedback.php | Purpose: Customer testimonials and feedback submission */
require_once 'includes/db.php';
require_once 'includes/functions.php';

$success = false;
$errors = [];
$form = ['full_name' => '', 'company_name' => '', 'email' => '', 'rating' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['full_name'] = htmlspecialchars(strip_tags(trim($_POST['full_name'] ?? '')));
    $form['company_name'] = htmlspecialchars(strip_tags(trim($_POST['company_name'] ?? '')));
    $form['email'] = htmlspecialchars(strip_tags(trim($_POST['email'] ?? '')));
    $form['rating'] = (int)($_POST['rating'] ?? 0);
    $form['message'] = htmlspecialchars(strip_tags(trim($_POST['message'] ?? '')));

    if (strlen($form['full_name']) < 2) $errors['full_name'] = 'Full name is required.';
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'A valid email is required.';
    if ($form['rating'] < 1 || $form['rating'] > 5) $errors['rating'] = 'Please select a rating between 1 and 5.';
    if (strlen($form['message']) < 20) $errors['message'] = 'Please provide at least 20 characters of feedback.';

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO customer_feedback (full_name, company_name, email, rating, message, is_approved) VALUES (?,?,?,?,?,0)");
            $stmt->execute([$form['full_name'], $form['company_name'], $form['email'], $form['rating'], $form['message']]);
            $success = true;
            $form = array_map(fn() => '', $form);
        } catch (PDOException $e) {
            error_log('Feedback insert error: ' . $e->getMessage());
            $errors['db'] = 'Unable to submit feedback. Please try again.';
        }
    }
}

$reviews = $pdo->query("SELECT * FROM customer_feedback WHERE is_approved = 1 ORDER BY submitted_at DESC")->fetchAll();
$avgRating = $pdo->query("SELECT ROUND(AVG(rating), 1) FROM customer_feedback WHERE is_approved = 1")->fetchColumn() ?: '4.8';
$reviewCount = count($reviews);

$pageTitle = 'Customer Feedback';
$currentPage = 'feedback';
require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container animate-on-scroll">
        <h1>Customer <span class="text-gradient">Feedback</span></h1>
        <p style="max-width:700px;margin:20px auto 0;color:rgba(255,255,255,0.7)">We pride ourselves on delivery excellence. Hear from the leaders who have integrated AI-Solutions into their daily operations.</p>
    </div>
</section>

<section style="background:var(--gradient-accent);padding:40px 0;color:white;text-align:center">
    <div class="container animate-on-scroll">
        <h2 style="color:white;font-size:2rem"><i class="fa-solid fa-star"></i> <?= e((string)$avgRating) ?> / 5.0</h2>
        <p style="font-weight:600;opacity:0.9">Based on <?= $reviewCount ?> verified client review<?= $reviewCount !== 1 ? 's' : '' ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid-3">
            <?php foreach ($reviews as $i => $review):
                $delay = ($i % 3) + 1;
            ?>
            <div class="card testimonial-card animate-on-scroll delay-<?= $delay ?>">
                <?= renderStars((int)$review['rating']) ?>
                <p>"<?= e($review['message']) ?>"</p>
                <hr style="margin:20px 0;border:0;border-top:1px solid #eee">
                <div class="client-info">
                    <div class="avatar"><?= e(getInitials($review['full_name'])) ?></div>
                    <div>
                        <strong><?= e($review['full_name']) ?></strong>
                        <?php if ($review['company_name']): ?>
                        <p class="text-muted" style="font-size:0.85rem"><?= e($review['company_name']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt" id="submit-feedback">
    <div class="container" style="max-width:700px">
        <div class="text-center animate-on-scroll" style="margin-bottom:40px">
            <h2>Share Your Experience</h2>
            <p class="text-muted">Your feedback helps us improve. Submissions are reviewed by our team before publication.</p>
        </div>

        <?php if ($success): ?>
        <div class="alert alert-success animate-on-scroll">
            <i class="fa-solid fa-circle-check" style="margin-right:10px"></i>
            Thank you for your feedback! It has been submitted and will appear on this page once approved by our team.
        </div>
        <?php else: ?>
        <?php if (isset($errors['db'])): ?><div class="alert alert-error"><?= e($errors['db']) ?></div><?php endif; ?>

        <form method="POST" action="feedback.php#submit-feedback" id="feedbackForm" class="card animate-on-scroll" novalidate>
            <div class="grid-2">
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" class="form-control <?= isset($errors['full_name']) ? 'error' : '' ?>" value="<?= e($form['full_name']) ?>" required>
                    <?php if (isset($errors['full_name'])): ?><span class="form-error-msg" style="display:block"><?= e($errors['full_name']) ?></span><?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="company_name">Company Name</label>
                    <input type="text" id="company_name" name="company_name" class="form-control" value="<?= e($form['company_name']) ?>">
                </div>
            </div>
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" class="form-control <?= isset($errors['email']) ? 'error' : '' ?>" value="<?= e($form['email']) ?>" required>
                <?php if (isset($errors['email'])): ?><span class="form-error-msg" style="display:block"><?= e($errors['email']) ?></span><?php endif; ?>
            </div>
            <div class="form-group">
                <label>Rating *</label>
                <div class="star-rating-input" id="starRating">
                    <?php for ($s = 5; $s >= 1; $s--): ?>
                    <input type="radio" name="rating" id="star<?= $s ?>" value="<?= $s ?>" <?= $form['rating'] == $s ? 'checked' : '' ?> required>
                    <label for="star<?= $s ?>" title="<?= $s ?> stars"><i class="fa-solid fa-star"></i></label>
                    <?php endfor; ?>
                </div>
                <?php if (isset($errors['rating'])): ?><span class="form-error-msg" style="display:block"><?= e($errors['rating']) ?></span><?php endif; ?>
            </div>
            <div class="form-group">
                <label for="message">Your Feedback *</label>
                <textarea id="message" name="message" class="form-control <?= isset($errors['message']) ? 'error' : '' ?>" rows="5" placeholder="Tell us about your experience with AI-Solutions (min 20 characters)..." required><?= e($form['message']) ?></textarea>
                <?php if (isset($errors['message'])): ?><span class="form-error-msg" style="display:block"><?= e($errors['message']) ?></span><?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary btn-lg" style="width:100%">Submit Feedback</button>
        </form>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
