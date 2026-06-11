<?php
// frontend/home.php
// index.php includes helpers.php and loads Database connection before this file.
require_once FRONTEND_DIR . '/common/header.php';

// Fetch dynamic content for frontend elements (using $db loaded in header.php)
$banners = $db->query("SELECT * FROM `banners` WHERE `status` = 'active' ORDER BY `sort_order` ASC")->fetchAll();
$testimonials = $db->query("SELECT * FROM `testimonials` WHERE `status` = 'active' ORDER BY `id` DESC LIMIT 6")->fetchAll();
$featuredProducts = $db->query("SELECT * FROM `products` WHERE `status` = 'active' AND `featured` = 1 ORDER BY `id` DESC LIMIT 4")->fetchAll();
$recentBlogs = $db->query("SELECT * FROM `blogs` WHERE `status` = 'active' ORDER BY `id` DESC LIMIT 3")->fetchAll();
?>

    <!-- 1. Banners Slider Carousel -->
    <?php if(!empty($banners)): ?>
        <div id="homeCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <?php foreach($banners as $index => $banner): ?>
                    <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="<?= $index ?>" class="<?= $index === 0 ? 'active' : '' ?>" aria-current="<?= $index === 0 ? 'true' : 'false' ?>"></button>
                <?php endforeach; ?>
            </div>
            
            <div class="carousel-inner">
                <?php foreach($banners as $index => $banner): ?>
                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                        <img src="<?= UPLOAD_URL . sanitize($banner['image']) ?>" alt="<?= sanitize($banner['title']) ?>">
                        <div class="carousel-caption container text-start">
                            <h1 class="display-3 fw-bold text-white"><?= sanitize($banner['title']) ?></h1>
                            <?php if(!empty($banner['subtitle'])): ?>
                                <p class="lead text-primary-light fs-3 mb-3"><?= sanitize($banner['subtitle']) ?></p>
                            <?php endif; ?>
                            <?php if(!empty($banner['description'])): ?>
                                <p class="fs-5 mb-4 text-slate-300" style="max-width: 600px;"><?= sanitize($banner['description']) ?></p>
                            <?php endif; ?>
                            <?php if(!empty($banner['button_text'])): ?>
                                <a href="<?= sanitize($banner['button_url']) ?>" class="btn btn-primary btn-lg px-4 py-2.5 rounded-pill shadow-lg border-0 bg-primary-gradient"><?= sanitize($banner['button_text']) ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    <?php else: ?>
        <div class="bg-dark text-white text-center py-5 d-flex align-items-center justify-content-center" style="height: 350px;">
            <div>
                <h1 class="fw-bold"><i class="fas fa-home me-2"></i>Welcome to <?= sanitize($settings['website_name'] ?? 'Admin Panel') ?></h1>
                <p class="text-muted">Upload slide banners in the Banner Manager to populate this slideshow!</p>
            </div>
        </div>
    <?php endif; ?>

    <!-- 2. Featured Products Section -->
    <section class="py-5 bg-light">
        <div class="container py-4">
            <h2 class="section-title text-dark">Featured Products</h2>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4 mt-2">
                <?php if(!empty($featuredProducts)): ?>
                    <?php foreach($featuredProducts as $prod): ?>
                        <div class="col">
                            <div class="product-card h-100 border-0 shadow-sm">
                                <img src="<?= UPLOAD_URL . sanitize($prod['image']) ?>" class="card-img-top" alt="<?= sanitize($prod['name']) ?>">
                                <div class="card-body p-4 d-flex flex-column">
                                    <h5 class="fw-bold text-dark mb-1"><?= sanitize($prod['name']) ?></h5>
                                    <span class="text-muted small mb-2"><?= sanitize($prod['short_description']) ?></span>
                                    <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top">
                                        <span class="fw-bold fs-5 text-primary">$<?= number_format($prod['price'], 2) ?></span>
                                        <span class="badge bg-success rounded-pill px-2.5 py-1.5 small">Available</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-4 text-muted">
                        <i class="fas fa-box-open d-block fs-2 mb-2"></i>No featured products configured. Add products in the Product Manager.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 3. Testimonials Section -->
    <section class="py-5 bg-white">
        <div class="container py-4">
            <h2 class="section-title text-dark text-center mx-auto" style="max-width: 300px; padding-bottom: 15px;">What Clients Say</h2>
            <div class="row row-cols-1 row-cols-md-3 g-4 mt-2">
                <?php if(!empty($testimonials)): ?>
                    <?php foreach($testimonials as $item): ?>
                        <div class="col">
                            <div class="testimonial-card border h-100">
                                <div class="text-warning mb-3">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <i class="<?= $i <= $item['rating'] ? 'fas' : 'far' ?> fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                                <p class="text-secondary small-plus italic mb-4" style="font-style: italic;">"<?= sanitize($item['message']) ?>"</p>
                                <div class="d-flex align-items-center border-top pt-3 mt-auto">
                                    <?php if(!empty($item['image'])): ?>
                                        <img src="<?= UPLOAD_URL . $item['image'] ?>" alt="" class="rounded-circle me-3" style="width: 45px; height: 45px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" style="width: 45px; height: 45px; font-size: 14px;">
                                            <?= strtoupper(substr($item['name'], 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0"><?= sanitize($item['name']) ?></h6>
                                        <span class="text-muted small"><?= sanitize($item['designation']) ?>, <?= sanitize($item['company']) ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-4 text-muted">
                        <i class="far fa-comments d-block fs-2 mb-2"></i>No feedback found.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 4. Blog Posts Excerpts -->
    <section class="py-5 bg-light">
        <div class="container py-4">
            <h2 class="section-title text-dark">Latest Articles</h2>
            <div class="row row-cols-1 row-cols-md-3 g-4 mt-2">
                <?php if(!empty($recentBlogs)): ?>
                    <?php foreach($recentBlogs as $blog): ?>
                        <div class="col">
                            <div class="blog-card h-100 border-0 shadow-sm">
                                <img src="<?= UPLOAD_URL . sanitize($blog['featured_image']) ?>" class="card-img-top" alt="<?= sanitize($blog['title']) ?>">
                                <div class="card-body p-4 d-flex flex-column">
                                    <span class="text-muted small d-block mb-2"><i class="far fa-calendar me-1"></i><?= date('M j, Y', strtotime($blog['created_at'])) ?></span>
                                    <h5 class="fw-bold text-dark mb-2"><?= sanitize($blog['title']) ?></h5>
                                    <p class="text-secondary small mb-4"><?= sanitize($blog['short_description']) ?></p>
                                    <div class="mt-auto border-top pt-3">
                                        <a href="<?= BASE_URL ?>blog-details?slug=<?= sanitize($blog['slug']) ?>" class="btn btn-link text-primary p-0 fw-semibold text-decoration-none">
                                            Read Full Article <i class="fas fa-arrow-right small ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-4 text-muted">
                        <i class="far fa-newspaper d-block fs-2 mb-2"></i>No blog posts available.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

<?php require_once FRONTEND_DIR . '/common/footer.php'; ?>
