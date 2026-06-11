<!-- create error page for 404 not found, and update index.php to route to it when no route or file is found -->
<?php 
// frontend/404.php
// index.php includes helpers.php and loads Database connection before this file.
$pageTitle = 'Page Not Found';
require_once FRONTEND_DIR . '/common/header.php';
?>

    <div class="container text-center my-5">
        <h1 class="display-1 fw-bold text-primary">404</h1>
        <p class="lead text-muted mb-4">Oops! The page you're looking for doesn't exist.</p>
        <a href="<?= BASE_URL ?>" class="btn btn-primary py-2 px-4 rounded-3 bg-primary-gradient shadow-sm">
            <i class="fas fa-home me-2"></i>Go to Homepage
        </a>
    </div>

<?php require_once FRONTEND_DIR . '/common/footer.php'; ?>