<?php
/** File: events.php | Purpose: Events and photo gallery (database-driven) */
require_once 'includes/db.php';
require_once 'includes/functions.php';

$events = $pdo->query("SELECT * FROM events WHERE status = 'upcoming' ORDER BY event_date ASC")->fetchAll();

// Fetch all gallery items
$galleryItems = $pdo->query("SELECT * FROM gallery ORDER BY event_date DESC")->fetchAll();

// Define professional metadata for each category
$categoryMeta = [
    'conferences' => [
        'title' => 'Digital Innovation Summits',
        'subtitle' => 'Professional Conferences',
        'description' => 'Highlights from our senior briefings and technology roadshows across the UK and beyond.',
        'metric' => 'Industry Insights'
    ],
    'workshops' => [
        'title' => 'Rapid Prototyping Labs',
        'subtitle' => 'Interactive Workshops',
        'description' => 'Hands-on sessions where business ideas transform into functional AI prototypes in real-time.',
        'metric' => 'Skills Development'
    ],
    'exhibitions' => [
        'title' => 'Technology Experience Expos',
        'subtitle' => 'Public Exhibitions',
        'description' => 'Engaging with the tech community through live demos and interactive showcase environments.',
        'metric' => 'Community Reach'
    ],
    'launches' => [
        'title' => 'Product Pioneer Reveals',
        'subtitle' => 'Capability Launches',
        'description' => 'The moments we introduced new AI capabilities and virtual assistant generations to the world.',
        'metric' => 'Innovation Milestones'
    ],
    'innovation' => [
        'title' => 'Future of Work Forums',
        'subtitle' => 'Thought Leadership',
        'description' => 'Collaborative discussions on responsible AI, global expansion, and workplace transformation.',
        'metric' => 'Strategic Growth'
    ]
];

// Group items into albums
$galleryAlbums = [];
$grouped = [];
foreach ($galleryItems as $item) {
    if (!isset($grouped[$item['category']])) {
        $grouped[$item['category']] = [];
    }
    $grouped[$item['category']][] = [
        'src' => $item['image_url'],
        'title' => $item['title'],
        'caption' => $item['caption'],
        'date' => $item['event_date']
    ];
}

foreach ($grouped as $cat => $photos) {
    $meta = $categoryMeta[$cat] ?? [
        'title' => ucfirst($cat) . ' Gallery',
        'subtitle' => 'Event Photos',
        'description' => 'Moments from our ' . $cat . ' engagements.',
        'metric' => count($photos) . ' Photos'
    ];

    $galleryAlbums[] = [
        'category' => $cat,
        'title' => $meta['title'],
        'subtitle' => $meta['subtitle'],
        'date' => $photos[0]['date'] ? formatDate($photos[0]['date'], 'Y') : 'Recent',
        'description' => $meta['description'],
        'metric' => $meta['metric'],
        'cover' => $photos[0]['src'],
        'photos' => $photos
    ];
}

$pageTitle = 'Events & Gallery';
$currentPage = 'events';
require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container animate-on-scroll">
        <h1>Events & <span class="text-gradient">Gallery</span></h1>
        <p style="max-width:700px;margin:20px auto 0;color:rgba(255,255,255,0.7)">Connect with us in person and see the highlights from our latest innovation summits and community expos.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center animate-on-scroll" style="margin-bottom:60px">
            <h2 style="font-size:2.3rem">Upcoming Events</h2>
        </div>
        <div style="max-width:900px;margin:0 auto">
            <?php foreach ($events as $i => $event):
                $date = strtotime($event['event_date']);
                $spotsLeft = max(0, $event['capacity'] - $event['registered_count']);
            ?>
            <div class="event-card animate-on-scroll delay-<?= ($i % 3) + 1 ?>">
                <?php if ($event['image_url']): ?>
                <img src="<?= e($event['image_url']) ?>" alt="" class="event-thumb">
                <?php else: ?>
                <div class="event-date-badge">
                    <span><?= date('d', $date) ?></span>
                    <?= strtoupper(date('M', $date)) ?>
                </div>
                <?php endif; ?>
                <div style="flex:1">
                    <h3 style="margin-bottom:10px"><?= e($event['title']) ?></h3>
                    <p style="font-size:0.9rem;color:var(--text-muted);margin-bottom:10px">
                        <i class="fa-regular fa-calendar" style="color:var(--accent-blue)"></i>
                        <?= formatDate($event['event_date'], 'l, d F Y') ?>
                    </p>
                    <p style="font-size:0.9rem;color:var(--text-muted);margin-bottom:10px">
                        <i class="fa-solid fa-location-dot" style="color:var(--accent-blue)"></i>
                        <?= e($event['location']) ?>
                    </p>
                    <p class="text-muted"><?= e(truncate($event['description'], 200)) ?></p>
                    <p style="font-size:0.8rem;margin-top:10px" class="text-muted">
                        <i class="fa-solid fa-users" style="color:var(--accent-teal)"></i>
                        <?= $spotsLeft ?> of <?= (int)$event['capacity'] ?> places available
                    </p>
                </div>
                <a href="event-register.php?slug=<?= e($event['slug']) ?>" class="btn btn-secondary">Register Interest</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="gallery-section-heading animate-on-scroll">
            <span class="gallery-eyebrow">Promotional Events</span>
            <h2>Photo Gallery</h2>
            <p>Moments from our recent projects and community engagements, captured across conferences, workshops, exhibitions, launches, and innovation forums.</p>
        </div>

        <div class="gallery-filters animate-on-scroll" id="galleryFilters">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="conferences">Conferences</button>
            <button class="filter-btn" data-filter="workshops">Workshops</button>
            <button class="filter-btn" data-filter="exhibitions">Exhibitions</button>
            <button class="filter-btn" data-filter="launches">Launches</button>
            <button class="filter-btn" data-filter="innovation">Innovation</button>
        </div>

        <div class="gallery-grid" id="galleryGrid">
            <?php if (empty($galleryAlbums)): ?>
            <div style="grid-column:1/-1;padding:80px;text-align:center;background:var(--dark-secondary);border-radius:20px">
                <i class="fa-regular fa-images" style="font-size:4rem;color:rgba(255,255,255,0.05);margin-bottom:20px"></i>
                <p style="color:var(--text-muted)">The photo gallery is currently being curated. Check back soon for our latest event highlights.</p>
            </div>
            <?php endif; ?>

            <?php foreach ($galleryAlbums as $i => $album): ?>
            <button class="gallery-item animate-on-scroll delay-<?= ($i % 3) + 1 ?>" type="button"
                data-category="<?= e($album['category']) ?>"
                data-photos='<?= e(json_encode($album['photos'])) ?>'
                data-title="<?= e($album['title']) ?>"
                data-subtitle="<?= e($album['subtitle']) ?>">
                <img src="<?= e($album['cover']) ?>" alt="<?= e($album['title']) ?>">
                <span class="gallery-item-badge"><?= e($album['subtitle']) ?></span>
                <span class="gallery-photo-count"><i class="fa-regular fa-images"></i> <?= count($album['photos']) ?> photos</span>
                <div class="gallery-caption">
                    <p><?= e($album['title']) ?></p>
                    <small><?= e($album['description']) ?></small>
                    <span><?= e($album['date']) ?> | <?= e($album['metric']) ?></span>
                </div>
                <div class="gallery-preview-strip" aria-hidden="true">
                    <?php foreach (array_slice($album['photos'], 0, 4) as $photo): ?>
                    <img src="<?= e($photo['src']) ?>" alt="">
                    <?php endforeach; ?>
                </div>
            </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div id="lightbox" class="lightbox" role="dialog" aria-hidden="true">
    <button class="lightbox-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    <div class="lightbox-shell">
        <div class="lightbox-media">
            <button class="lightbox-nav lightbox-prev" type="button" aria-label="Previous photo"><span aria-hidden="true">&lsaquo;</span></button>
            <img src="" alt="" id="lightboxImg">
            <button class="lightbox-nav lightbox-next" type="button" aria-label="Next photo"><span aria-hidden="true">&rsaquo;</span></button>
        </div>
        <div class="lightbox-details">
            <span id="lightboxKicker">Photo Gallery</span>
            <h3 id="lightboxTitle"></h3>
            <p id="lightboxCaption"></p>
            <div class="lightbox-thumbs" id="lightboxThumbs"></div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
