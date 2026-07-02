<?php
/**
 * File: article.php
 * Purpose: Full article detail page
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';

$slug = trim($_GET['slug'] ?? '');
if ($slug === '') {
    header('Location: articles.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT a.*, c.name AS category_name, c.slug AS category_slug
    FROM articles a
    LEFT JOIN article_categories c ON a.category_id = c.id
    WHERE a.slug = ? AND a.status = 'published'
    LIMIT 1
");
$stmt->execute([$slug]);
$article = $stmt->fetch();

if (!$article) {
    http_response_code(404);
    $pageTitle = 'Article Not Found';
    $currentPage = 'articles';
    require_once 'includes/header.php';
    echo '<section class="section"><div class="container text-center"><h1>Article Not Found</h1><a href="articles.php" class="btn btn-primary">Browse Articles</a></div></section>';
    require_once 'includes/footer.php';
    exit;
}

$related = $pdo->prepare("
    SELECT a.slug, a.title, a.featured_image, c.name AS category_name, a.published_at
    FROM articles a
    LEFT JOIN article_categories c ON a.category_id = c.id
    WHERE a.status = 'published' AND a.id != ? AND a.category_id = ?
    ORDER BY a.published_at DESC LIMIT 3
");
$related->execute([$article['id'], $article['category_id']]);
$relatedArticles = $related->fetchAll();

$shareUrl = urlencode('http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/AI Solutions/article.php?slug=' . $article['slug']);
$shareTitle = urlencode($article['title']);

function renderArticleContent(string $content): string {
    $html = '';
    foreach (explode("\n\n", $content) as $block) {
        $block = trim($block);
        if ($block === '') continue;
        if (str_starts_with($block, '## ')) {
            $html .= '<h2>' . e(substr($block, 3)) . '</h2>';
        } elseif (str_starts_with($block, '### ')) {
            $html .= '<h3>' . e(substr($block, 4)) . '</h3>';
        } else {
            $html .= '<p>' . nl2br(e($block)) . '</p>';
        }
    }
    return $html;
}

$pageTitle = $article['title'];
$currentPage = 'articles';
require_once 'includes/header.php';
?>

<section class="article-hero" style="background-image: linear-gradient(rgba(10,15,44,0.75), rgba(10,15,44,0.9)), url('<?= e($article['featured_image']) ?>')">
    <div class="container animate-on-scroll">
        <a href="articles.php" class="breadcrumb-link light"><i class="fa-solid fa-arrow-left"></i> All Articles</a>
        <?php if ($article['category_name']): ?>
        <span class="hero-badge"><?= e($article['category_name']) ?></span>
        <?php endif; ?>
        <h1 style="color:white;max-width:800px"><?= e($article['title']) ?></h1>
        <div class="article-meta">
            <div class="avatar"><?= e($article['author_avatar'] ?: getInitials($article['author_name'])) ?></div>
            <div>
                <strong style="color:white"><?= e($article['author_name']) ?></strong>
                <?php if ($article['author_role']): ?><span style="color:rgba(255,255,255,0.6);display:block;font-size:0.85rem"><?= e($article['author_role']) ?></span><?php endif; ?>
            </div>
            <span class="meta-divider">·</span>
            <span><?= formatDate($article['published_at']) ?></span>
            <span class="meta-divider">·</span>
            <span><?= (int)$article['read_time'] ?> min read</span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container article-layout">
        <article class="article-content animate-on-scroll">
            <?= renderArticleContent($article['content']) ?>

            <div class="share-bar">
                <span>Share this article:</span>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="https://www.instagram.com/" target="_blank" rel="noopener" aria-label="Follow on Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="mailto:?subject=<?= $shareTitle ?>&body=<?= $shareUrl ?>" aria-label="Share via email"><i class="fa-solid fa-envelope"></i></a>
            </div>
        </article>

        <?php if ($relatedArticles): ?>
        <aside class="related-articles animate-on-scroll delay-2">
            <h3>Related Articles</h3>
            <?php foreach ($relatedArticles as $rel): ?>
            <a href="article.php?slug=<?= e($rel['slug']) ?>" class="related-card">
                <img src="<?= e($rel['featured_image']) ?>" alt="">
                <div>
                    <span class="hero-badge" style="font-size:0.65rem"><?= e($rel['category_name']) ?></span>
                    <h4><?= e($rel['title']) ?></h4>
                    <small class="text-muted"><?= formatDate($rel['published_at']) ?></small>
                </div>
            </a>
            <?php endforeach; ?>
        </aside>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
