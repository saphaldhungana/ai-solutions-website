<?php
/** File: index.php | Purpose: Homepage | Author: AI-Solutions Dev Team | Year: 2025 */
require_once 'includes/db.php';
require_once 'includes/functions.php';

$solutions = $pdo->query("SELECT title, slug, short_description, icon_class FROM software_solutions WHERE status = 'published' ORDER BY sort_order LIMIT 3")->fetchAll();
$caseStudies = $pdo->query("SELECT slug, client_name, industry, featured_image, problem_statement, success_metrics FROM case_studies WHERE status = 'published' AND is_featured = 1 ORDER BY created_at DESC LIMIT 3")->fetchAll();
$articles = $pdo->query("SELECT a.slug, a.title, a.summary, a.featured_image, c.name AS category_name FROM articles a LEFT JOIN article_categories c ON a.category_id = c.id WHERE a.status = 'published' ORDER BY a.published_at DESC LIMIT 2")->fetchAll();
$testimonials = $pdo->query("SELECT full_name, company_name, rating, message FROM customer_feedback WHERE is_approved = 1 ORDER BY submitted_at DESC LIMIT 2")->fetchAll();
$events = $pdo->query("SELECT slug, title, event_date, location, description FROM events WHERE status = 'upcoming' ORDER BY event_date ASC LIMIT 2")->fetchAll();
$inquiryCount = (int) $pdo->query('SELECT COUNT(*) FROM inquiries')->fetchColumn();
$galleryPreview = $pdo->query("SELECT image_url, title, category FROM gallery ORDER BY event_date DESC LIMIT 6")->fetchAll();

$pageTitle = 'Home';
$currentPage = 'home';
require_once 'includes/header.php';
?>

<section class="hero">
    <div class="container hero-content animate-on-scroll">
        <span class="hero-badge">Pioneering AI in the Workplace</span>
        <h1>Innovating the <span class="text-gradient">Future of Work</span></h1>
        <p>We leverage advanced artificial intelligence to transform digital employee experiences, accelerating design, engineering, and innovation for modern industries.</p>
        <div class="hero-btns">
            <a href="solutions.php" class="btn btn-primary btn-lg">Explore Our Solutions</a>
            <a href="contact.php" class="btn btn-secondary btn-lg">Get In Touch</a>
        </div>
    </div>
    <a href="#stats" class="scroll-down"><i class="fa-solid fa-chevron-down"></i></a>
</section>

<section id="stats" class="stats-banner">
    <div class="container grid-4">
        <div class="stat-item text-center animate-on-scroll delay-1"><h2>200+</h2><p>Clients Served</p></div>
        <div class="stat-item text-center animate-on-scroll delay-2"><h2>98%</h2><p>Satisfaction Rate</p></div>
        <div class="stat-item text-center animate-on-scroll delay-3"><h2>15+</h2><p>Industries</p></div>
        <div class="stat-item text-center animate-on-scroll delay-4"><h2>24/7</h2><p>AI Support</p></div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="intro-split animate-on-scroll">
            <div>
                <h2 style="font-size:2.5rem;margin-bottom:20px">AI-Powered Software for Modern Enterprises</h2>
                <p class="text-muted" style="font-size:1.1rem;margin-bottom:20px">AI-Solutions is a Sunderland-based technology company specialising in intelligent automation, predictive analytics, and digital employee experience. We help organisations across the UK and beyond harness artificial intelligence to solve real business challenges.</p>
                <p class="text-muted">From rapid prototyping to enterprise-scale deployment, our team combines deep technical expertise with a genuine understanding of how people work. The result is software that feels human-engineered, not machine-generated.</p>
            </div>
            <div class="intro-visual">
                <img src="https://images.unsplash.com/photo-1677442136019-21780ecad995?w=600&q=80" alt="AI technology visualization" style="border-radius:var(--radius-lg);box-shadow:var(--shadow-lg)">
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center animate-on-scroll" style="max-width:700px;margin:0 auto 60px">
            <h2 style="font-size:2.5rem;margin-bottom:20px">Why AI-Solutions?</h2>
            <p class="text-muted">We do not just provide software; we engineer intelligent ecosystems that empower your workforce and streamline complex digital operations.</p>
        </div>
        <div class="grid-3">
            <div class="card animate-on-scroll delay-1"><div class="card-icon"><i class="fa-solid fa-brain"></i></div><h3>AI-Powered Intelligence</h3><p>Neural networks trained on industry-specific datasets provide insights that traditional monitoring tools simply miss.</p></div>
            <div class="card animate-on-scroll delay-2"><div class="card-icon"><i class="fa-solid fa-bolt"></i></div><h3>Rapid Prototyping</h3><p>Move from concept to functional AI prototype in days. Our modular platform allows unprecedented speed in digital innovation.</p></div>
            <div class="card animate-on-scroll delay-3"><div class="card-icon"><i class="fa-solid fa-earth-americas"></i></div><h3>Global Impact</h3><p>Headquartered in Sunderland, serving the world. We deliver digital employee excellence across five continents.</p></div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="text-center animate-on-scroll" style="margin-bottom:50px"><h2>Our Software Solutions</h2></div>
        <div class="grid-3" style="margin-bottom:40px">
            <?php foreach ($solutions as $i => $sol): ?>
            <div class="card solution-card animate-on-scroll delay-<?= ($i % 3) + 1 ?>">
                <div class="card-icon"><i class="<?= e($sol['icon_class']) ?>"></i></div>
                <h3><?= e($sol['title']) ?></h3>
                <p><?= e(truncate($sol['short_description'], 120)) ?></p>
                <a href="solution.php?slug=<?= e($sol['slug']) ?>" class="text-gradient" style="font-weight:600">Learn More &rarr;</a>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center animate-on-scroll"><a href="solutions.php" class="btn btn-secondary">View All Solutions &rarr;</a></div>
    </div>
</section>

<section class="section section-dark">
    <div class="container usp-split">
        <div class="animate-on-scroll">
            <h2 style="color:white;font-size:2.5rem;margin-bottom:20px">The AI-Solutions Difference</h2>
            <p style="color:rgba(255,255,255,0.7);margin-bottom:30px">Our unique combination of real-time monitoring and generative AI creates a self-healing digital workplace. We do not just find problems; we build the agents that solve them.</p>
            <ul style="margin-bottom:40px">
                <li style="margin-bottom:15px;display:flex;align-items:center;gap:15px"><i class="fa-solid fa-circle-check" style="color:var(--accent-teal)"></i> Integrated AI Virtual Assistant for instant support.</li>
                <li style="margin-bottom:15px;display:flex;align-items:center;gap:15px"><i class="fa-solid fa-circle-check" style="color:var(--accent-teal)"></i> Proactive analytics to reduce employee frustration.</li>
                <li style="margin-bottom:15px;display:flex;align-items:center;gap:15px"><i class="fa-solid fa-circle-check" style="color:var(--accent-teal)"></i> Modular pricing that scales with your innovation.</li>
            </ul>
            <button class="btn btn-primary ai-chat-trigger" onclick="document.querySelector('.ai-chat-toggle').click()">Meet Our AI Assistant</button>
        </div>
        <div class="usp-visual animate-on-scroll delay-3">
            <div class="glow-box">
                <div class="floating-label" style="top:-20px;left:-20px">Real-time Analysis</div>
                <div class="floating-label" style="bottom:10px;right:-30px">Neural Optimization</div>
                <div class="floating-label" style="top:50%;left:110%">DEX 9.8/10</div>
            </div>
        </div>
    </div>
</section>

<?php if ($caseStudies): ?>
<section class="section">
    <div class="container">
        <div class="text-center animate-on-scroll" style="margin-bottom:50px">
            <h2>Featured Case Studies</h2>
            <p class="text-muted">Real results from organisations that trusted AI-Solutions</p>
        </div>
        <div class="grid-3">
            <?php foreach ($caseStudies as $i => $cs):
                $metrics = jsonFieldDecode($cs['success_metrics']);
                $top = $metrics[0] ?? null;
            ?>
            <div class="card animate-on-scroll delay-<?= ($i % 3) + 1 ?>" style="padding:0;overflow:hidden">
                <img src="<?= e($cs['featured_image']) ?>" alt="<?= e($cs['client_name']) ?>" style="width:100%;height:180px;object-fit:cover">
                <div style="padding:25px">
                    <span class="hero-badge" style="font-size:0.7rem"><?= e($cs['industry']) ?></span>
                    <h3 style="margin:12px 0"><?= e($cs['client_name']) ?></h3>
                    <p class="text-muted" style="font-size:0.9rem;margin-bottom:15px"><?= e(truncate($cs['problem_statement'], 100)) ?></p>
                    <?php if ($top): ?><p class="text-gradient" style="font-weight:700"><?= e($top['value']) ?> <?= e($top['label']) ?></p><?php endif; ?>
                    <a href="case-study.php?slug=<?= e($cs['slug']) ?>" class="btn btn-secondary btn-sm" style="margin-top:15px">Read Case Study</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center" style="margin-top:40px"><a href="past-solutions.php" class="btn btn-primary">View All Case Studies</a></div>
    </div>
</section>
<?php endif; ?>

<?php if ($testimonials): ?>
<section class="section section-alt">
    <div class="container">
        <div class="text-center animate-on-scroll" style="margin-bottom:60px"><h2>What Our Clients Say</h2></div>
        <div class="grid-2" style="margin-bottom:40px">
            <?php foreach ($testimonials as $i => $t): ?>
            <div class="card testimonial-card animate-on-scroll delay-<?= $i + 1 ?>">
                <?= renderStars((int)$t['rating']) ?>
                <p>"<?= e(truncate($t['message'], 200)) ?>"</p>
                <div class="client-info">
                    <div class="avatar"><?= e(getInitials($t['full_name'])) ?></div>
                    <div><strong><?= e($t['full_name']) ?></strong><p class="text-muted"><?= e($t['company_name']) ?></p></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center animate-on-scroll"><a href="feedback.php" class="text-gradient" style="font-weight:600">Read All Reviews &rarr;</a></div>
    </div>
</section>
<?php endif; ?>

<?php if ($articles): ?>
<section class="section">
    <div class="container">
        <div class="text-center animate-on-scroll" style="margin-bottom:50px"><h2>Latest Insights</h2></div>
        <div class="grid-2">
            <?php foreach ($articles as $i => $art): ?>
            <div class="card animate-on-scroll delay-<?= $i + 1 ?>" style="padding:0;overflow:hidden">
                <img src="<?= e($art['featured_image']) ?>" alt="<?= e($art['title']) ?>" style="width:100%;height:220px;object-fit:cover">
                <div style="padding:30px">
                    <span class="hero-badge" style="font-size:0.7rem;padding:3px 10px"><?= e($art['category_name'] ?? 'Insights') ?></span>
                    <h3 style="margin:15px 0"><?= e($art['title']) ?></h3>
                    <p class="text-muted" style="margin-bottom:20px"><?= e(truncate($art['summary'], 120)) ?></p>
                    <a href="article.php?slug=<?= e($art['slug']) ?>" class="btn btn-secondary btn-sm">Read More</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center animate-on-scroll" style="margin-top:40px"><a href="articles.php" class="btn btn-primary">Visit Our Articles &rarr;</a></div>
    </div>
</section>
<?php endif; ?>

<?php if ($events): ?>
<section class="section section-alt">
    <div class="container">
        <div class="text-center animate-on-scroll" style="margin-bottom:50px"><h2>Upcoming Events</h2></div>
        <div class="grid-2">
            <?php foreach ($events as $i => $ev): ?>
            <div class="card animate-on-scroll delay-<?= $i + 1 ?>">
                <h3 style="margin-bottom:10px"><?= e($ev['title']) ?></h3>
                <p class="text-muted" style="font-size:0.9rem;margin-bottom:8px"><i class="fa-regular fa-calendar" style="color:var(--accent-blue)"></i> <?= formatDate($ev['event_date'], 'd M Y') ?></p>
                <p class="text-muted" style="font-size:0.9rem;margin-bottom:15px"><i class="fa-solid fa-location-dot" style="color:var(--accent-blue)"></i> <?= e(truncate($ev['location'], 50)) ?></p>
                <p class="text-muted" style="margin-bottom:20px"><?= e(truncate($ev['description'], 120)) ?></p>
                <a href="event-register.php?slug=<?= e($ev['slug']) ?>" class="btn btn-secondary btn-sm">Register Interest</a>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center" style="margin-top:40px"><a href="events.php" class="btn btn-primary">View All Events</a></div>
    </div>
</section>
<?php endif; ?>

<?php if ($galleryPreview): ?>
<section class="section">
    <div class="container">
        <div class="text-center animate-on-scroll" style="margin-bottom:50px">
            <span class="hero-badge">Visual Showcase</span>
            <h2>Photo Gallery</h2>
            <p class="text-muted">Explore highlights from our latest innovation summits and digital events.</p>
        </div>
        <div class="gallery-grid">
            <?php foreach ($galleryPreview as $i => $item): ?>
            <div class="gallery-item animate-on-scroll delay-<?= ($i % 3) + 1 ?>">
                <img src="<?= e($item['image_url']) ?>" alt="<?= e($item['title']) ?>">
                <div class="gallery-caption">
                    <p><?= e($item['title']) ?></p>
                    <span><?= strtoupper(e($item['category'])) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center" style="margin-top:40px"><a href="events.php" class="btn btn-primary">Visit Full Gallery</a></div>
    </div>
</section>
<?php endif; ?>

<section class="section cta-banner">
    <div class="container text-center animate-on-scroll">
        <h2 style="font-size:2.5rem;margin-bottom:20px">Ready to Transform Your Digital Workplace?</h2>
        <p class="text-muted" style="max-width:600px;margin:0 auto 30px">Book a free consultation with our Sunderland innovation team and discover how AI can accelerate your next project.</p>
        <div style="display:flex;gap:15px;justify-content:center;flex-wrap:wrap">
            <a href="contact.php" class="btn btn-primary btn-lg">Get Started Today</a>
            <a href="solutions.php" class="btn btn-secondary btn-lg">Explore Solutions</a>
        </div>
    </div>
</section>

<section class="section" id="admin-portal" style="background:var(--dark-secondary);overflow:hidden;position:relative">
    <div class="container">
        <div class="usp-split">
            <div class="animate-on-scroll delay-1" style="position:relative">
                <div style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:40px">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;margin-bottom:20px">
                        <div style="background:rgba(0,168,255,0.06);border:1px solid rgba(0,168,255,0.15);border-radius:12px;padding:20px">
                            <p style="color:rgba(255,255,255,0.4);font-size:0.7rem;text-transform:uppercase;margin-bottom:5px">Total Inquiries</p>
                            <h3 style="color:var(--accent-blue);font-size:2rem;margin:0"><?= $inquiryCount ?></h3>
                        </div>
                        <div style="background:rgba(0,212,170,0.06);border:1px solid rgba(0,212,170,0.15);border-radius:12px;padding:20px">
                            <p style="color:rgba(255,255,255,0.4);font-size:0.7rem;text-transform:uppercase;margin-bottom:5px">Active Events</p>
                            <h3 style="color:var(--accent-teal);font-size:2rem;margin:0"><?= count($events) ?></h3>
                        </div>
                    </div>
                    <p style="color:rgba(255,255,255,0.3);font-size:0.75rem"><i class="fa-solid fa-lock" style="color:var(--accent-teal)"></i> End-to-end session encryption · Password Protected</p>
                </div>
            </div>
            <div class="animate-on-scroll delay-2">
                <span class="hero-badge" style="margin-bottom:20px;display:inline-block">Secure Admin Portal</span>
                <h2 style="color:white;font-size:2.5rem;margin-bottom:20px">The <span class="text-gradient">Intelligence Hub</span> Behind the Scenes</h2>
                <p style="color:rgba(255,255,255,0.7);margin-bottom:25px">Password-protected admin area with full CRUD management for inquiries, feedback, events, articles, gallery, case studies, and software solutions.</p>
                <a href="admin/login.php" class="btn btn-primary btn-lg"><i class="fa-solid fa-right-to-bracket" style="margin-right:8px"></i> Access Admin Portal</a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
