<?php
// views/layouts/header.php
$settings = get_settings();
$currentUser = auth();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) : 'Admin' ?> | <?= sanitize($settings['website_name'] ?? 'Admin Panel') ?></title>
    <!-- Google Fonts (Outfit) -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= BASE_URL ?>assets/css/admin.css?v=<?= time() ?>" rel="stylesheet">
    
    <!-- jQuery (must load in head for some dynamic layout requirements) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        (function() {
            const theme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
</head>
<body>

    <div class="d-flex" id="wrapper">
        
        <!-- Sidebar Navigation -->
        <?php require_once VIEWS_DIR . '/layouts/sidebar.php'; ?>
        
        <!-- Page Content Wrapper -->
        <div id="page-content-wrapper">
            
            <!-- Navbar Header -->
            <nav class="navbar navbar-expand-lg navbar-admin px-4 py-3">
                <div class="container-fluid">
                    <button class="btn btn-outline-secondary border-0 rounded-circle me-3" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <!-- Breadcrumbs -->
                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>admin/dashboard">Home</a></li>
                            <?php if (isset($breadcrumbs) && is_array($breadcrumbs)): ?>
                                <?php foreach ($breadcrumbs as $label => $link): ?>
                                    <?php if ($link): ?>
                                        <li class="breadcrumb-item"><a href="<?= BASE_URL . $link ?>"><?= sanitize($label) ?></a></li>
                                    <?php else: ?>
                                        <li class="breadcrumb-item active" aria-current="page"><?= sanitize($label) ?></li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="breadcrumb-item active" aria-current="page"><?= isset($pageTitle) ? sanitize($pageTitle) : 'Dashboard' ?></li>
                            <?php endif; ?>
                        </ol>
                    </nav>

                    <div class="ms-auto d-flex align-items-center">
                        <!-- Theme Toggle Switch -->
                        <button class="btn btn-outline-secondary border-0 rounded-circle me-3" id="themeToggle" title="Toggle Light/Dark Mode" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-moon" id="themeToggleIcon" style="font-size: 1.1rem;"></i>
                        </button>

                        <!-- User Actions Dropdown -->
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle text-dark fw-medium d-flex align-items-center" href="#" role="button" id="userMenuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px; font-size: 14px; font-weight: 600;">
                                    <?= strtoupper(substr($currentUser['name'] ?? 'A', 0, 1)) ?>
                                </div>
                                <span class="d-none d-sm-inline"><?= sanitize($currentUser['name'] ?? 'Admin') ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2 rounded-3" aria-labelledby="userMenuDropdown" style="width: 230px;">
                                <li class="px-3 py-2 border-bottom">
                                    <span class="d-block fw-semibold text-dark"><?= sanitize($currentUser['name'] ?? 'Admin') ?></span>
                                    <span class="d-block text-muted small"><?= sanitize($currentUser['role_name'] ?? 'Administrator') ?></span>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="#" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                                        <i class="fas fa-key text-muted me-2"></i> Change Password
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="<?= BASE_URL ?>" target="_blank">
                                        <i class="fas fa-globe text-muted me-2"></i> Visit Website
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item py-2 text-danger" href="<?= BASE_URL ?>admin/logout" id="logoutBtn">
                                        <i class="fas fa-sign-out-alt me-2"></i> Sign Out
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Page Panel Container -->
            <div class="container-fluid p-4">
