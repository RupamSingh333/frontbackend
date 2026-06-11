<?php
// frontend/common/header.php
$db = Database::connect();
$settings = get_settings();
$currentUser = auth();

// Fetch dynamic menus for public frontend (exclude admin routes)
try {
    $parentMenus = $db->query("
        SELECT * FROM `menus` 
        WHERE `status` = 'active' 
          AND `parent_id` IS NULL 
          AND `menu_url` NOT LIKE 'admin%' 
        ORDER BY `sort_order` ASC
    ")->fetchAll();
} catch (Exception $e) {
    $parentMenus = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($metaTitle) ? sanitize($metaTitle) : sanitize($pageTitle ?? 'Home') ?></title>
    <meta name="keywords" content="<?= sanitize($metaKeywords ?? ($settings['meta_keywords'] ?? '')) ?>">
    <meta name="description" content="<?= sanitize($metaDescription ?? ($settings['meta_description'] ?? '')) ?>">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8fafc;
            color: #334155;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
        }
        .navbar-brand img {
            max-height: 45px;
        }
        .carousel-item {
            height: 550px;
            background-color: #0f172a;
        }
        .carousel-item img {
            height: 100%;
            width: 100%;
            object-fit: cover;
            opacity: 0.5;
        }
        .carousel-caption {
            z-index: 10;
            margin-bottom: 80px;
        }
        .section-title {
            position: relative;
            margin-bottom: 45px;
            font-weight: 700;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: #4f46e5;
        }
        .product-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            background: #fff;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        .product-card img {
            height: 220px;
            object-fit: cover;
        }
        .testimonial-card {
            border: none;
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }
        .blog-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            transition: all 0.3s ease;
        }
        .blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        .blog-card img {
            height: 200px;
            object-fit: cover;
        }
        .header-banner {
            background-size: cover;
            background-position: center;
            height: 250px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }
        .header-banner::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.65);
            z-index: 1;
        }
        .header-banner-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }
        .contact-box, .about-card, .page-content-box {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
            padding: 40px;
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }
        footer {
            background-color: #0f172a;
            color: #94a3b8;
            font-size: 0.9rem;
        }
        footer a {
            color: #cbd5e1;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        footer a:hover {
            color: #fff;
        }
    </style>
    <!-- Header analytics tag code -->
    <?= $settings['google_analytics_code'] ?? '' ?>
</head>
<body>

    <!-- Header Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand text-primary fw-bold" href="<?= BASE_URL ?>">
                <?php if(!empty($settings['logo'])): ?>
                    <img src="<?= UPLOAD_URL . $settings['logo'] ?>" alt="Logo">
                <?php else: ?>
                    <i class="fas fa-shield-halved me-2"></i><?= sanitize($settings['website_name'] ?? 'Admin Panel') ?>
                <?php endif; ?>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu" aria-controls="mainMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="mainMenu">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <?php foreach ($parentMenus as $parent): ?>
                        <?php if ($parent['menu_url'] === '#'): ?>
                            <!-- Dropdown Menu category -->
                            <?php
                            try {
                                $stmt = $db->prepare("
                                    SELECT * FROM `menus` 
                                    WHERE `status` = 'active' 
                                      AND `parent_id` = ? 
                                      AND `menu_url` NOT LIKE 'admin%' 
                                    ORDER BY `sort_order` ASC
                                ");
                                $stmt->execute([$parent['id']]);
                                $submenus = $stmt->fetchAll();
                            } catch (Exception $e) { 
                                $submenus = []; 
                            }
                            ?>
                            <?php if(!empty($submenus)): ?>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle text-dark fw-medium px-3" href="#" id="drop-<?= $parent['id'] ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <?= sanitize($parent['menu_name']) ?>
                                    </a>
                                    <ul class="dropdown-menu border-0 shadow-lg" aria-labelledby="drop-<?= $parent['id'] ?>">
                                        <?php foreach ($submenus as $sub): ?>
                                            <?php
                                            $linkUrl = (strpos($sub['menu_url'], 'admin') === 0) ? BASE_URL . $sub['menu_url'] : BASE_URL . trim($sub['menu_url'], '/');
                                            ?>
                                            <li><a class="dropdown-item py-2" href="<?= $linkUrl ?>"><?= sanitize($sub['menu_name']) ?></a></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </li>
                            <?php endif; ?>
                        <?php else: ?>
                            <!-- Single parent Link -->
                            <?php
                            $linkUrl = (strpos($parent['menu_url'], 'admin') === 0) ? BASE_URL . $parent['menu_url'] : BASE_URL . trim($parent['menu_url'], '/');
                            ?>
                            <li class="nav-item">
                                <a class="nav-link text-dark fw-medium px-3" href="<?= $linkUrl ?>"><?= sanitize($parent['menu_name']) ?></a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    
                    <!-- Quick action button -->
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <?php if ($currentUser): ?>
                            <a class="btn btn-primary px-4 rounded-pill shadow-sm" href="<?= BASE_URL ?>admin/dashboard"><i class="fas fa-gauge me-1"></i> Dashboard</a>
                        <?php else: ?>
                            <a class="btn btn-outline-primary px-4 rounded-pill" href="<?= BASE_URL ?>admin/login"><i class="fas fa-sign-in-alt me-1"></i> Login</a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
