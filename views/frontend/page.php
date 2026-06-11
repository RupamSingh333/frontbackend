<?php
// views/frontend/page.php
// index.php includes helpers.php and loads Database connection before this file.

// Set SEO metadata for the shared header
$pageTitle = $dynamicPage['title'];
$metaTitle = !empty($dynamicPage['meta_title']) ? $dynamicPage['meta_title'] : $dynamicPage['title'];
$metaKeywords = $dynamicPage['meta_keywords'];
$metaDescription = $dynamicPage['meta_description'];

require_once FRONTEND_DIR . '/common/header.php';
?>

    <!-- Header Banner background -->
    <div class="header-banner" style="background-image: url('<?= !empty($dynamicPage['banner_image']) ? UPLOAD_URL . $dynamicPage['banner_image'] : 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&q=80&w=1200' ?>');">
        <div class="header-banner-content container">
            <h1 class="display-4 fw-bold mb-0"><?= sanitize($dynamicPage['title']) ?></h1>
            <p class="lead text-primary-light mb-0 mt-2">Dynamic Website Module</p>
        </div>
    </div>

    <!-- Page Body content -->
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="page-content-box">
                    <article class="text-secondary animate-fade-in" style="line-height: 1.8;">
                        <?= htmlspecialchars_decode($dynamicPage['content']) ?>
                    </article>
                </div>
            </div>
        </div>
    </div>

<?php require_once FRONTEND_DIR . '/common/footer.php'; ?>
