<?php
// frontend/about-us.php
// index.php includes helpers.php and loads Database connection before this file.
$pageTitle = 'About Us';
require_once FRONTEND_DIR . '/common/header.php';

// Fetch active team members to showcase on About Us page
try {
    $teamMembers = $db->query("SELECT * FROM `team_members` WHERE `status` = 'active' ORDER BY `id` ASC")->fetchAll();
} catch (Exception $e) {
    $teamMembers = [];
}
?>

    <!-- Header Banner -->
    <div class="header-banner" style="background-image: url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=1200');">
        <div class="header-banner-content container">
            <h1 class="display-4 fw-bold mb-0">About Our Company</h1>
            <p class="lead text-primary-light mb-0 mt-2">Discover our story, values, and leadership team</p>
        </div>
    </div>

    <!-- Main About Content Box -->
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="about-card">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6">
                            <h6 class="text-primary fw-bold text-uppercase mb-2">Who We Are</h6>
                            <h2 class="fw-bold text-dark mb-4">Driving innovation and excellence in web solution delivery</h2>
                            <p class="text-secondary mb-3">
                                Welcome to <strong><?= sanitize($settings['website_name'] ?? 'Admin Panel Core') ?></strong>. 
                                We are committed to providing robust, content-rich systems that allow users to manage every aspect of their online presence dynamically. Our technology empowers administrators, editors, and managers with state-of-the-art tools, removing the need for manual code updates.
                            </p>
                            <p class="text-secondary mb-4">
                                Our platform integrates custom-built modules for Banners, Products, Services, Blogs, and Team members. We follow standard MVC architecture to guarantee safety, speed, and long-term scalability.
                            </p>
                            <div class="row g-3">
                                <div class="col-sm-6 d-flex align-items-center">
                                    <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <span class="fw-medium text-dark small">100% Dynamic Content</span>
                                </div>
                                <div class="col-sm-6 d-flex align-items-center">
                                    <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <span class="fw-medium text-dark small">Role-Based Security</span>
                                </div>
                                <div class="col-sm-6 d-flex align-items-center">
                                    <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <span class="fw-medium text-dark small">Media Manager Library</span>
                                </div>
                                <div class="col-sm-6 d-flex align-items-center">
                                    <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <span class="fw-medium text-dark small">SEO Optimized Framework</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&q=80&w=600" class="img-fluid rounded-4 shadow-sm" alt="About us visual mockup">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Core Values Section -->
    <section class="py-5 bg-light">
        <div class="container py-4">
            <div class="text-center max-w-lg mx-auto mb-5">
                <h6 class="text-primary fw-bold text-uppercase mb-2">Our Philosophy</h6>
                <h2 class="fw-bold text-dark">The Values that Guide Us</h2>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card value-card h-100 p-4">
                        <div class="card-body">
                            <div class="value-icon"><i class="fas fa-rocket"></i></div>
                            <h5 class="fw-bold text-dark mb-3">Agility & Innovation</h5>
                            <p class="text-secondary small mb-0">We build software systems that adapt instantly, using secure Core PHP technologies that load quickly and scale with minimum technical debt.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card value-card h-100 p-4">
                        <div class="card-body">
                            <div class="value-icon"><i class="fas fa-shield-halved"></i></div>
                            <h5 class="fw-bold text-dark mb-3">Trust & Security</h5>
                            <p class="text-secondary small mb-0">Every form is safeguarded with CSRF tokens, user passwords are encrypted with industry-standard bcrypt, and access roles are validated via middlewares.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card value-card h-100 p-4">
                        <div class="card-body">
                            <div class="value-icon"><i class="fas fa-gem"></i></div>
                            <h5 class="fw-bold text-dark mb-3">Seamless UX Design</h5>
                            <p class="text-secondary small mb-0">Aesthetics and usability are at our core. We integrate clean Bootstrap components and real-time dashboard analytics to give users a premium feel.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Members Section -->
    <section class="py-5 bg-white">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase mb-2">Our Leadership</h6>
                <h2 class="fw-bold text-dark">Meet the Experts</h2>
                <p class="text-muted small">Our professionals are here to support your content-management goals</p>
            </div>
            
            <div class="row g-4 justify-content-center">
                <?php if(!empty($teamMembers)): ?>
                    <?php foreach($teamMembers as $member): ?>
                        <div class="col-md-3">
                            <div class="card team-card h-100">
                                <?php if(!empty($member['profile_image'])): ?>
                                    <img src="<?= UPLOAD_URL . sanitize($member['profile_image']) ?>" alt="<?= sanitize($member['name']) ?>">
                                <?php else: ?>
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center fw-bold" style="height: 320px; font-size: 2.5rem;">
                                        <?= strtoupper(substr($member['name'], 0, 1)) ?>
                                    </div>
                                <?php endif; ?>
                                <div class="card-body p-4 text-center">
                                    <h5 class="fw-bold text-dark mb-1"><?= sanitize($member['name']) ?></h5>
                                    <span class="text-primary small d-block mb-3"><?= sanitize($member['designation']) ?></span>
                                    <?php if(!empty($member['bio'])): ?>
                                        <p class="text-secondary small mb-3"><?= sanitize($member['bio']) ?></p>
                                    <?php endif; ?>
                                    <div class="d-flex justify-content-center gap-2">
                                        <?php if(!empty($member['facebook_url'])): ?>
                                            <a href="<?= sanitize($member['facebook_url']) ?>" class="social-link" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                        <?php endif; ?>
                                        <?php if(!empty($member['linkedin_url'])): ?>
                                            <a href="<?= sanitize($member['linkedin_url']) ?>" class="social-link" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                                        <?php endif; ?>
                                        <?php if(!empty($member['instagram_url'])): ?>
                                            <a href="<?= sanitize($member['instagram_url']) ?>" class="social-link" target="_blank"><i class="fab fa-instagram"></i></a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-4 text-muted">
                        <i class="fas fa-users-slash d-block fs-2 mb-2"></i>No team members found. Add team members under the Team Members menu in Admin Panel.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

<?php require_once FRONTEND_DIR . '/common/footer.php'; ?>
