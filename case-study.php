<?php
/**
 * File: case-study.php
 * Purpose: Dedicated case study detail page
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';

$slug = trim($_GET['slug'] ?? '');
if ($slug === '') {
    header('Location: past-solutions.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM case_studies WHERE slug = ? AND status = 'published' LIMIT 1");
$stmt->execute([$slug]);
$study = $stmt->fetch();

if (!$study) {
    http_response_code(404);
    $pageTitle = 'Case Study Not Found';
    $currentPage = 'past-solutions';
    require_once 'includes/header.php';
    echo '<section class="section"><div class="container text-center"><h1>Case Study Not Found</h1><a href="past-solutions.php" class="btn btn-primary">View All Case Studies</a></div></section>';
    require_once 'includes/footer.php';
    exit;
}

$metrics = jsonFieldDecode($study['success_metrics']);
$techList = array_map('trim', explode(',', $study['technologies_used']));

$pageTitle = $study['title'];
$currentPage = 'past-solutions';
require_once 'includes/header.php';
?>

<section class="case-hero">
    <img src="<?= e($study['featured_image']) ?>" alt="<?= e($study['client_name']) ?>" class="case-hero-img">
    <div class="case-hero-overlay">
        <div class="container animate-on-scroll">
            <a href="past-solutions.php" class="breadcrumb-link light"><i class="fa-solid fa-arrow-left"></i> All Case Studies</a>
            <span class="hero-badge"><?= e($study['industry']) ?></span>
            <h1 style="color:white"><?= e($study['title']) ?></h1>
            <p style="color:rgba(255,255,255,0.8)">Client: <?= e($study['client_name']) ?> <?php if ($study['client_since']): ?> · Partner since <?= e($study['client_since']) ?><?php endif; ?></p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="detail-grid">
            <div class="detail-main animate-on-scroll">
                <div class="case-block">
                    <h2><i class="fa-solid fa-triangle-exclamation" style="color:var(--accent-blue)"></i> The Challenge</h2>
                    <p class="text-muted"><?= e($study['problem_statement']) ?></p>
                </div>
                <div class="case-block">
                    <h2><i class="fa-solid fa-lightbulb" style="color:var(--accent-teal)"></i> Our Solution</h2>
                    <p class="text-muted"><?= e($study['proposed_solution']) ?></p>
                </div>
                <div class="case-block">
                    <h2><i class="fa-solid fa-gears" style="color:var(--accent-blue)"></i> Development Process</h2>
                    <p class="text-muted"><?= e($study['development_process']) ?></p>
                </div>
                <div class="case-block">
                    <h2><i class="fa-solid fa-chart-line" style="color:var(--accent-teal)"></i> Measurable Results</h2>
                    <p class="text-muted"><?= e($study['measurable_results']) ?></p>
                </div>
                <blockquote class="client-quote animate-on-scroll">
                    <p><?= e($study['client_feedback']) ?></p>
                </blockquote>
            </div>
            <aside class="detail-sidebar animate-on-scroll delay-2">
                <?php if ($metrics): ?>
                <div class="card">
                    <h4>Success Metrics</h4>
                    <?php foreach ($metrics as $m): ?>
                    <div class="metric-row">
                        <span class="metric-value text-gradient"><?= e($m['value']) ?></span>
                        <span class="metric-label"><?= e($m['label']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <div class="card">
                    <h4>Technologies Used</h4>
                    <div class="tag-cloud">
                        <?php foreach ($techList as $tech): ?>
                        <span class="tag-badge"><?= e($tech) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="card cta-card">
                    <h4>Similar challenge?</h4>
                    <p class="text-muted">Let us show you how AI-Solutions can deliver comparable results for your organisation.</p>
                    <a href="contact.php" class="btn btn-primary" style="width:100%">Start a Project</a>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
