<?php
/**
 * File: solution.php
 * Purpose: Dedicated software solution detail page
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';

$slug = trim($_GET['slug'] ?? '');
if ($slug === '') {
    header('Location: solutions.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM software_solutions WHERE slug = ? AND status = 'published' LIMIT 1");
$stmt->execute([$slug]);
$solution = $stmt->fetch();

if (!$solution) {
    http_response_code(404);
    $pageTitle = 'Solution Not Found';
    $currentPage = 'solutions';
    require_once 'includes/header.php';
    echo '<section class="section"><div class="container text-center"><h1>Solution Not Found</h1><p class="text-muted" style="margin:20px 0">The solution you requested does not exist.</p><a href="solutions.php" class="btn btn-primary">View All Solutions</a></div></section>';
    require_once 'includes/footer.php';
    exit;
}

$features = jsonFieldDecode($solution['features']);
$benefits = jsonFieldDecode($solution['benefits']);
$process  = jsonFieldDecode($solution['implementation_process']);
$industries = jsonFieldDecode($solution['industries_served']);
$metrics  = jsonFieldDecode($solution['success_metrics']);
$outcomes = jsonFieldDecode($solution['client_outcomes']);

$pageTitle = $solution['title'];
$currentPage = 'solutions';
require_once 'includes/header.php';
?>

<section class="solution-hero" style="background-image: linear-gradient(rgba(10,15,44,0.85), rgba(10,15,44,0.92)), url('<?= e($solution['image_url']) ?>')">
    <div class="container animate-on-scroll">
        <a href="solutions.php" class="breadcrumb-link"><i class="fa-solid fa-arrow-left"></i> All Solutions</a>
        <div class="solution-hero-icon"><i class="<?= e($solution['icon_class']) ?>"></i></div>
        <h1><?= e($solution['hero_title'] ?: $solution['title']) ?></h1>
        <p><?= e($solution['hero_subtitle'] ?: $solution['short_description']) ?></p>
        <div class="hero-btns">
            <a href="contact.php" class="btn btn-primary btn-lg">Request a Demo</a>
            <button class="btn btn-secondary btn-lg ai-chat-trigger" onclick="document.querySelector('.ai-chat-toggle').click()">Ask Our AI Assistant</button>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="detail-grid">
            <div class="detail-main animate-on-scroll">
                <h2>Overview</h2>
                <p class="text-muted lead-text"><?= e($solution['overview']) ?></p>

                <?php if ($features): ?>
                <h3 style="margin-top:40px">Key Features</h3>
                <ul class="feature-list">
                    <?php foreach ($features as $f): ?>
                    <li><i class="fa-solid fa-circle-check"></i> <?= e($f) ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>

                <?php if ($process): ?>
                <h3 style="margin-top:40px">Implementation Process</h3>
                <div class="process-steps">
                    <?php foreach ($process as $i => $step): ?>
                    <div class="process-step">
                        <span class="step-num"><?= $i + 1 ?></span>
                        <p><?= e($step) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <?php if ($outcomes): ?>
                <h3 style="margin-top:40px">Client Outcomes</h3>
                <div class="outcome-cards">
                    <?php foreach ($outcomes as $o): ?>
                    <div class="outcome-card"><i class="fa-solid fa-quote-left"></i><p><?= e($o) ?></p></div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <aside class="detail-sidebar animate-on-scroll delay-2">
                <?php if ($benefits): ?>
                <div class="card">
                    <h4>Benefits</h4>
                    <ul class="sidebar-list">
                        <?php foreach ($benefits as $b): ?>
                        <li><i class="fa-solid fa-check"></i> <?= e($b) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <?php if ($industries): ?>
                <div class="card">
                    <h4>Industries Served</h4>
                    <div class="tag-cloud">
                        <?php foreach ($industries as $ind): ?>
                        <span class="tag-badge"><?= e($ind) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="card cta-card">
                    <h4>Ready to get started?</h4>
                    <p class="text-muted">Speak with our Sunderland team about deploying <?= e($solution['title']) ?> in your organisation.</p>
                    <a href="contact.php" class="btn btn-primary" style="width:100%">Contact Us</a>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php if ($metrics): ?>
<section class="section section-dark">
    <div class="container">
        <h2 class="text-center" style="color:white;margin-bottom:40px">Success Metrics</h2>
        <div class="grid-3">
            <?php foreach ($metrics as $m): ?>
            <div class="stat-item text-center animate-on-scroll">
                <h2 class="text-gradient"><?= e($m['value']) ?></h2>
                <p style="color:rgba(255,255,255,0.7)"><?= e($m['label']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section section-alt text-center">
    <div class="container animate-on-scroll">
        <h2>Transform Your Operations Today</h2>
        <p class="text-muted" style="margin:20px auto 30px;max-width:600px">Join 200+ organisations that trust AI-Solutions to deliver measurable results with <?= e($solution['title']) ?>.</p>
        <a href="contact.php" class="btn btn-primary btn-lg">Schedule a Consultation</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
