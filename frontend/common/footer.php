<?php
// frontend/common/footer.php
$db = Database::connect();
$settings = get_settings();

// Fetch dynamic pages to link in footer (like Privacy Policy, Terms & Conditions)
try {
    $footerPages = $db->query("
        SELECT `title`, `slug` 
        FROM `pages` 
        WHERE `status` = 'active' 
        ORDER BY `id` ASC
    ")->fetchAll();
} catch (Exception $e) {
    $footerPages = [];
}
?>
    <!-- Footer Area -->
    <footer class="pt-5 pb-4 mt-auto">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold text-white mb-3"><?= sanitize($settings['website_name'] ?? 'Admin Panel') ?></h5>
                    <p class="small"><?= sanitize($settings['footer_content'] ?: 'A complete dynamic Admin Panel built using Core PHP 8+ and Bootstrap 5.') ?></p>
                    <div class="d-inline-flex gap-3 fs-5 mt-2">
                        <?php if(!empty($settings['facebook_url'])): ?>
                            <a href="<?= sanitize($settings['facebook_url']) ?>" target="_blank"><i class="fab fa-facebook"></i></a>
                        <?php endif; ?>
                        <?php if(!empty($settings['instagram_url'])): ?>
                            <a href="<?= sanitize($settings['instagram_url']) ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                        <?php endif; ?>
                        <?php if(!empty($settings['linkedin_url'])): ?>
                            <a href="<?= sanitize($settings['linkedin_url']) ?>" target="_blank"><i class="fab fa-linkedin"></i></a>
                        <?php endif; ?>
                        <?php if(!empty($settings['youtube_url'])): ?>
                            <a href="<?= sanitize($settings['youtube_url']) ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="col-lg-3 mb-4">
                    <h6 class="fw-bold text-white mb-3">Quick Links & Policies</h6>
                    <ul class="list-unstyled small lh-lg">
                        <li><a href="<?= BASE_URL ?>"><i class="fas fa-angle-right me-1"></i> Home</a></li>
                        <li><a href="<?= BASE_URL ?>about-us"><i class="fas fa-angle-right me-1"></i> About Us</a></li>
                        <li><a href="<?= BASE_URL ?>contact"><i class="fas fa-angle-right me-1"></i> Contact Us</a></li>
                        <?php foreach ($footerPages as $fPage): ?>
                            <li>
                                <a href="<?= BASE_URL . sanitize($fPage['slug']) ?>">
                                    <i class="fas fa-angle-right me-1"></i> <?= sanitize($fPage['title']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="col-lg-3 mb-4">
                    <h6 class="fw-bold text-white mb-3">Address & Contact</h6>
                    <ul class="list-unstyled small lh-lg">
                        <?php if(!empty($settings['phone'])): ?>
                            <li><i class="fas fa-phone me-2"></i><?= sanitize($settings['phone']) ?></li>
                        <?php endif; ?>
                        <?php if(!empty($settings['email'])): ?>
                            <li><i class="fas fa-envelope me-2"></i><a href="mailto:<?= sanitize($settings['email']) ?>"><?= sanitize($settings['email']) ?></a></li>
                        <?php endif; ?>
                        <?php if(!empty($settings['address'])): ?>
                            <li class="mt-2"><i class="fas fa-location-dot me-2"></i><?= sanitize($settings['address']) ?></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            
            <hr class="border-secondary my-4">
            
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start small">
                    <?= sanitize($settings['copyright_text'] ?: '© 2026 Admin Panel.') ?>
                </div>
                <div class="col-md-6 text-center text-md-end small mt-2 mt-md-0">
                    Powered by Websuntech
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery, Popper & Bootstrap 5 Bundle -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
