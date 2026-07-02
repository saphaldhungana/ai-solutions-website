<?php
/** File: articles.php | Purpose: Blog listing with load more */
require_once 'includes/db.php';
require_once 'includes/functions.php';

$featured = $pdo->query("
    SELECT a.*, c.name AS category_name
    FROM articles a
    LEFT JOIN article_categories c ON a.category_id = c.id
    WHERE a.status = 'published' AND a.is_featured = 1
    ORDER BY a.published_at DESC LIMIT 1
")->fetch();

$initial = $pdo->query("
    SELECT a.*, c.name AS category_name
    FROM articles a
    LEFT JOIN article_categories c ON a.category_id = c.id
    WHERE a.status = 'published' AND a.is_featured = 0
    ORDER BY a.published_at DESC LIMIT 6
")->fetchAll();

$totalNonFeatured = (int) $pdo->query("SELECT COUNT(*) FROM articles WHERE status = 'published' AND is_featured = 0")->fetchColumn();

$pageTitle = 'Articles';
$currentPage = 'articles';
require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container animate-on-scroll">
        <h1>Latest <span class="text-gradient">Insights</span></h1>
        <p style="max-width:700px;margin:20px auto 0;color:rgba(255,255,255,0.7)">Thought leadership on the intersection of artificial intelligence, employee experience, and digital transformation.</p>
    </div>
</section>

<?php if ($featured): ?>
<section class="section">
    <div class="container">
        <div class="card featured-article-card animate-on-scroll">
            <div class="featured-article-img" style="background-image:url('<?= e($featured['featured_image']) ?>')"></div>
            <div class="featured-article-content">
                <span class="hero-badge"><?= e($featured['category_name'] ?? 'Featured') ?></span>
                <h2><?= e($featured['title']) ?></h2>
                <p class="text-muted"><?= e($featured['summary']) ?></p>
                <div class="article-meta-inline">
                    <div class="avatar"><?= e($featured['author_avatar'] ?: getInitials($featured['author_name'])) ?></div>
                    <div>
                        <strong><?= e($featured['author_name']) ?></strong><br>
                        <span class="text-muted"><?= formatDate($featured['published_at']) ?> · <?= (int)$featured['read_time'] ?> min read</span>
                    </div>
                </div>
                <a href="article.php?slug=<?= e($featured['slug']) ?>" class="btn btn-primary">Read Full Article</a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section section-alt">
    <div class="container">
        <div class="grid-3" id="articlesGrid">
            <?php foreach ($initial as $i => $art):
                $delay = ($i % 3) + 1;
            ?>
            <div class="card article-card animate-on-scroll delay-<?= $delay ?>" style="padding:0;overflow:hidden">
                <img src="<?= e($art['featured_image']) ?>" alt="<?= e($art['title']) ?>" style="width:100%;height:200px;object-fit:cover">
                <div style="padding:30px">
                    <span class="hero-badge" style="font-size:0.7rem;padding:3px 10px"><?= e($art['category_name'] ?? 'Insights') ?></span>
                    <h3 style="margin:15px 0;font-size:1.3rem"><?= e($art['title']) ?></h3>
                    <p class="text-muted" style="font-size:0.9rem;margin-bottom:20px"><?= e(truncate($art['summary'], 120)) ?></p>
                    <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.8rem" class="text-muted">
                        <span><?= formatDate($art['published_at']) ?></span>
                        <a href="article.php?slug=<?= e($art['slug']) ?>" class="btn btn-secondary btn-sm">Read Full Article</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ($totalNonFeatured > 6): ?>
        <div class="text-center" style="margin-top:60px">
            <button type="button" class="btn btn-secondary" id="loadMoreArticles" data-offset="6" data-total="<?= $totalNonFeatured ?>">
                <span class="btn-text">Load More Articles</span>
                <span class="btn-loading" style="display:none"><i class="fa-solid fa-spinner fa-spin"></i> Loading...</span>
            </button>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
