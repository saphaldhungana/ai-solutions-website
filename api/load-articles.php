<?php
/**
 * File: api/load-articles.php
 * Purpose: AJAX endpoint for Load More Articles
 */
header('Content-Type: application/json');
require_once '../includes/db.php';
require_once '../includes/functions.php';

$offset = max(0, (int)($_GET['offset'] ?? 0));
$limit  = min(12, max(1, (int)($_GET['limit'] ?? 6)));
$excludeFeatured = (int)($_GET['exclude_featured'] ?? 1);

try {
    $where = "WHERE a.status = 'published'";
    if ($excludeFeatured) {
        $where .= " AND a.is_featured = 0";
    }

    $countStmt = $pdo->query("SELECT COUNT(*) FROM articles a $where");
    $total = (int) $countStmt->fetchColumn();

    $stmt = $pdo->prepare("
        SELECT a.slug, a.title, a.summary, a.featured_image, a.published_at,
               c.name AS category_name, a.author_name
        FROM articles a
        LEFT JOIN article_categories c ON a.category_id = c.id
        $where
        ORDER BY a.published_at DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->bindValue(2, $offset, PDO::PARAM_INT);
    $stmt->execute();
    $articles = $stmt->fetchAll();

    $html = '';
    foreach ($articles as $i => $art) {
        $delay = ($i % 3) + 1;
        $html .= '<div class="card article-card animate-on-scroll delay-' . $delay . ' animated" style="padding:0;overflow:hidden">';
        $html .= '<img src="' . e($art['featured_image']) . '" alt="' . e($art['title']) . '" style="width:100%;height:200px;object-fit:cover">';
        $html .= '<div style="padding:30px">';
        $html .= '<span class="hero-badge" style="font-size:0.7rem;padding:3px 10px">' . e($art['category_name'] ?? 'Insights') . '</span>';
        $html .= '<h3 style="margin:15px 0;font-size:1.3rem">' . e($art['title']) . '</h3>';
        $html .= '<p class="text-muted" style="font-size:0.9rem;margin-bottom:20px">' . e(truncate($art['summary'], 120)) . '</p>';
        $html .= '<div style="display:flex;justify-content:space-between;align-items:center;font-size:0.8rem" class="text-muted">';
        $html .= '<span>' . formatDate($art['published_at']) . '</span>';
        $html .= '<a href="article.php?slug=' . e($art['slug']) . '" class="btn btn-secondary btn-sm">Read Full Article</a>';
        $html .= '</div></div></div>';
    }

    echo json_encode([
        'success' => true,
        'html' => $html,
        'count' => count($articles),
        'total' => $total,
        'hasMore' => ($offset + $limit) < $total
    ]);
} catch (PDOException $e) {
    error_log('Load articles error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Unable to load articles']);
}
