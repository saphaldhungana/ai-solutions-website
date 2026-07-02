<?php
/** File: solutions.php | Purpose: Software solutions listing (database-driven) */
require_once 'includes/db.php';
require_once 'includes/functions.php';

$solutions = $pdo->query("SELECT * FROM software_solutions WHERE status = 'published' ORDER BY sort_order ASC")->fetchAll();

$pageTitle = 'Software Solutions';
$currentPage = 'solutions';
require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container animate-on-scroll">
        <h1>Software <span class="text-gradient">Solutions</span></h1>
        <p style="max-width:700px;margin:20px auto 0;color:rgba(255,255,255,0.7)">Explore our suite of AI-powered tools designed to optimise your digital environment and empower your workforce.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid-3">
            <?php foreach ($solutions as $i => $sol):
                $features = jsonFieldDecode($sol['features']);
                $delay = ($i % 3) + 1;
            ?>
            <div id="<?= e($sol['slug']) ?>" class="card solution-card animate-on-scroll delay-<?= $delay ?>">
                <div class="card-icon"><i class="<?= e($sol['icon_class']) ?>"></i></div>
                <h3><?= e($sol['title']) ?></h3>
                <p><?= e($sol['short_description']) ?></p>
                <?php if ($features): ?>
                <ul>
                    <?php foreach (array_slice($features, 0, 3) as $f): ?>
                    <li><i class="fa-solid fa-check"></i> <?= e($f) ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
                <a href="solution.php?slug=<?= e($sol['slug']) ?>" class="btn btn-primary btn-sm">Learn More</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="text-center animate-on-scroll" style="margin-bottom:60px">
            <h2 style="font-size:2.5rem;margin-bottom:20px">Affordable AI for Every Business</h2>
            <p class="text-muted">Choose a plan that fits your current needs and scale as your innovation appetite grows.</p>
        </div>
        <div class="pricing-grid">
            <div class="pricing-card animate-on-scroll delay-1">
                <h3 style="margin-bottom:10px">Basic</h3>
                <p class="text-muted">For small startups</p>
                <div class="price">£499<span>/mo</span></div>
                <ul class="text-muted" style="margin:30px 0;text-align:left">
                    <li style="margin-bottom:10px"><i class="fa-solid fa-check" style="color:var(--accent-teal);margin-right:10px"></i> 5 Core Features</li>
                    <li style="margin-bottom:10px"><i class="fa-solid fa-check" style="color:var(--accent-teal);margin-right:10px"></i> Standard Support</li>
                    <li style="margin-bottom:10px"><i class="fa-solid fa-check" style="color:var(--accent-teal);margin-right:10px"></i> 1 Sandbox Environment</li>
                    <li style="margin-bottom:10px"><i class="fa-solid fa-check" style="color:var(--accent-teal);margin-right:10px"></i> Community Forum Access</li>
                </ul>
                <a href="contact.php" class="btn btn-secondary" style="width:100%">Get Started</a>
            </div>
            <div class="pricing-card featured animate-on-scroll delay-2">
                <div class="popular-badge">Most Popular</div>
                <h3 style="margin-bottom:10px">Professional</h3>
                <p class="text-muted">For growing enterprises</p>
                <div class="price">£999<span>/mo</span></div>
                <ul class="text-muted" style="margin:30px 0;text-align:left">
                    <li style="margin-bottom:10px"><i class="fa-solid fa-check" style="color:var(--accent-teal);margin-right:10px"></i> 8 Core Features</li>
                    <li style="margin-bottom:10px"><i class="fa-solid fa-check" style="color:var(--accent-teal);margin-right:10px"></i> Priority Support</li>
                    <li style="margin-bottom:10px"><i class="fa-solid fa-check" style="color:var(--accent-teal);margin-right:10px"></i> 3 Sandbox Environments</li>
                    <li style="margin-bottom:10px"><i class="fa-solid fa-check" style="color:var(--accent-teal);margin-right:10px"></i> Advanced Analytics & API Access</li>
                </ul>
                <a href="contact.php" class="btn btn-primary" style="width:100%">Get Started</a>
            </div>
            <div class="pricing-card animate-on-scroll delay-3">
                <h3 style="margin-bottom:10px">Enterprise</h3>
                <p class="text-muted">Maximum impact</p>
                <div class="price">Custom</div>
                <ul class="text-muted" style="margin:30px 0;text-align:left">
                    <li style="margin-bottom:10px"><i class="fa-solid fa-check" style="color:var(--accent-teal);margin-right:10px"></i> 11+ Core Features</li>
                    <li style="margin-bottom:10px"><i class="fa-solid fa-check" style="color:var(--accent-teal);margin-right:10px"></i> 24/7 Dedicated Support</li>
                    <li style="margin-bottom:10px"><i class="fa-solid fa-check" style="color:var(--accent-teal);margin-right:10px"></i> Unlimited Sandboxes</li>
                    <li style="margin-bottom:10px"><i class="fa-solid fa-check" style="color:var(--accent-teal);margin-right:10px"></i> On-site Implementation</li>
                </ul>
                <a href="contact.php" class="btn btn-secondary" style="width:100%">Contact Sales</a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
