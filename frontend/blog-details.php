<?php
// frontend/blog-details.php
// index.php includes helpers.php and loads Database connection before this file.
$db = Database::connect();

$slug = $_GET['slug'] ?? '';
$blog = null;

if (!empty($slug)) {
    try {
        $stmt = $db->prepare("SELECT * FROM `blogs` WHERE `slug` = ? AND `status` = 'active' LIMIT 1");
        $stmt->execute([$slug]);
        $blog = $stmt->fetch();
    } catch (Exception $e) {
        $blog = null;
    }
}

// Fetch recent articles for the sidebar (excluding current)
$recentBlogs = [];
try {
    if ($blog) {
        $stmt = $db->prepare("SELECT * FROM `blogs` WHERE `status` = 'active' AND `id` != ? ORDER BY `id` DESC LIMIT 5");
        $stmt->execute([$blog['id']]);
        $recentBlogs = $stmt->fetchAll();
    } else {
        $recentBlogs = $db->query("SELECT * FROM `blogs` WHERE `status` = 'active' ORDER BY `id` DESC LIMIT 5")->fetchAll();
    }
} catch (Exception $e) {}

// Resolve SEO metadata for the header
$pageTitle = $blog ? $blog['title'] : 'Blog Article';
$metaTitle = ($blog && !empty($blog['meta_title'])) ? $blog['meta_title'] : $pageTitle . ' | ' . ($settings['website_name'] ?? 'Admin Panel');
$metaKeywords = ($blog && !empty($blog['meta_keywords'])) ? $blog['meta_keywords'] : ($settings['meta_keywords'] ?? '');
$metaDescription = ($blog && !empty($blog['meta_description'])) ? $blog['meta_description'] : ($settings['meta_description'] ?? '');

require_once FRONTEND_DIR . '/common/header.php';
?>

    <?php if ($blog): ?>
        <!-- Header Title Banner -->
        <div class="header-banner">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <span class="badge bg-primary px-3 py-2 rounded-pill mb-3">Blog Article</span>
                        <h1 class="display-5 fw-bold text-white mb-3"><?= sanitize($blog['title']) ?></h1>
                        <div class="d-flex align-items-center gap-3 text-slate-300 small">
                            <span><i class="far fa-calendar me-2"></i><?= date('F j, Y', strtotime($blog['created_at'])) ?></span>
                            <span><i class="far fa-user me-2"></i>By Editor</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="container py-5">
            <div class="row g-5">
                <!-- Blog Detail Column -->
                <div class="col-lg-8">
                    <!-- Featured Image -->
                    <?php if (!empty($blog['featured_image'])): ?>
                        <div class="mb-4 overflow-hidden rounded-4 shadow-sm">
                            <img src="<?= UPLOAD_URL . sanitize($blog['featured_image']) ?>" class="img-fluid w-100" alt="<?= sanitize($blog['title']) ?>" style="max-height: 480px; object-fit: cover;">
                        </div>
                    <?php endif; ?>

                    <!-- Short Excerpt -->
                    <?php if (!empty($blog['short_description'])): ?>
                        <p class="lead text-dark fw-medium mb-4 italic" style="border-left: 3px solid #6366f1; padding-left: 15px; font-style: italic;">
                            <?= sanitize($blog['short_description']) ?>
                        </p>
                    <?php endif; ?>

                    <!-- Article Body HTML content -->
                    <div class="blog-body bg-white p-4 p-md-5 rounded-4 shadow-sm mb-4">
                        <?= htmlspecialchars_decode($blog['description']) ?>
                    </div>
                    
                    <!-- Back navigation button -->
                    <a href="<?= BASE_URL ?>" class="btn btn-outline-primary px-4 rounded-pill"><i class="fas fa-arrow-left me-2"></i>Back to Home</a>
                </div>

                <!-- Sidebar Recent Posts Column -->
                <div class="col-lg-4">
                    <div class="card border-0 rounded-4 shadow-sm p-4 sticky-top" style="top: 100px;">
                        <h5 class="fw-bold text-dark mb-4 pb-2 border-bottom"><i class="fas fa-newspaper text-primary me-2"></i>Recent Articles</h5>
                        
                        <?php if (!empty($recentBlogs)): ?>
                            <div class="d-flex flex-column gap-3">
                                <?php foreach ($recentBlogs as $item): ?>
                                    <div class="d-flex align-items-center gap-3">
                                        <?php if (!empty($item['featured_image'])): ?>
                                            <img src="<?= UPLOAD_URL . sanitize($item['featured_image']) ?>" alt="" class="recent-blog-thumb flex-shrink-0">
                                        <?php else: ?>
                                            <div class="bg-light text-primary rounded d-flex align-items-center justify-content-center recent-blog-thumb flex-shrink-0"><i class="far fa-image"></i></div>
                                        <?php endif; ?>
                                        <div>
                                            <a href="<?= BASE_URL ?>blog-details?slug=<?= sanitize($item['slug']) ?>" class="text-dark fw-semibold text-decoration-none small d-block mb-1" style="line-height: 1.3;">
                                                <?= sanitize($item['title']) ?>
                                            </a>
                                            <span class="text-muted small-text" style="font-size: 0.75rem;"><i class="far fa-calendar me-1"></i><?= date('M j, Y', strtotime($item['created_at'])) ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted small mb-0">No other recent posts found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Fallback Page Not Found -->
        <div class="container py-5 text-center">
            <div class="py-5 bg-white rounded-4 shadow-sm max-w-md mx-auto my-5">
                <i class="fas fa-file-circle-exclamation text-warning display-1 mb-4"></i>
                <h2 class="fw-bold text-dark mb-3">Article Not Found</h2>
                <p class="text-secondary mb-4">The blog post you requested does not exist or has been removed.</p>
                <a href="<?= BASE_URL ?>" class="btn btn-primary px-4 rounded-pill bg-primary-gradient border-0 shadow-sm"><i class="fas fa-home me-2"></i>Go to Homepage</a>
            </div>
        </div>
    <?php endif; ?>

<?php require_once FRONTEND_DIR . '/common/footer.php'; ?>
