<?php
/** File: past-solutions.php | Purpose: Case studies listing (database-driven) */
require_once 'includes/db.php';
require_once 'includes/functions.php';

$studies = $pdo->query("SELECT * FROM case_studies WHERE status = 'published' ORDER BY is_featured DESC, created_at DESC")->fetchAll();

$pageTitle = 'Past Solutions';
$currentPage = 'past-solutions';
require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container animate-on-scroll">
        <h1>Past <span class="text-gradient">Solutions</span></h1>
        <p style="max-width:700px;margin:20px auto 0;color:rgba(255,255,255,0.7)">Real-world impact. See how we have helped leading UK organisations redefine their digital employee experience.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="case-studies-grid">
            <?php foreach ($studies as $i => $study):
                $metrics = jsonFieldDecode($study['success_metrics']);
                $topMetric = $metrics[0] ?? null;
                $delay = ($i % 2) + 1;
            ?>
            <article class="case-study-card card animate-on-scroll delay-<?= $delay ?>">
                <div class="case-card-image">
                    <img src="<?= e($study['featured_image']) ?>" alt="<?= e($study['client_name']) ?>">
                    <span class="case-industry-badge"><?= e($study['industry']) ?></span>
                </div>
                <div class="case-card-body">
                    <h3><?= e($study['client_name']) ?></h3>
                    <p class="text-muted" style="margin-bottom:15px"><?= e(truncate($study['problem_statement'], 180)) ?></p>
                    <?php if ($topMetric): ?>
                    <div class="case-metric-highlight">
                        <span class="text-gradient" style="font-size:1.4rem;font-weight:800"><?= e($topMetric['value']) ?></span>
                        <span class="text-muted" style="font-size:0.85rem"><?= e($topMetric['label']) ?></span>
                    </div>
                    <?php endif; ?>
                    <a href="case-study.php?slug=<?= e($study['slug']) ?>" class="btn btn-secondary btn-sm" style="margin-top:20px">Read Full Case Study</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt text-center">
    <div class="container animate-on-scroll">
        <h2 style="margin-bottom:20px">Have a project in mind?</h2>
        <p class="text-muted" style="margin-bottom:35px">Let us build the future of your company digital experience together.</p>
        <a href="contact.php" class="btn btn-primary btn-lg">Start your project with us &rarr;</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
