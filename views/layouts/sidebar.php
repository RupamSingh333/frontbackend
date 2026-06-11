<?php
// views/layouts/sidebar.php

/**
 * Resolve database module key from route URL
 */
function resolve_menu_module($url) {
    if ($url === '#') return null;
    $parts = explode('/', trim($url, '/'));
    $module = $parts[1] ?? 'dashboard';
    
    // Normalize dashes
    if ($module === 'team-members') {
        $module = 'team_members';
    } elseif ($module === 'activity-logs') {
        $module = 'activity_logs';
    }
    return $module;
}

try {
    $db = Database::connect();
    // Load active top-level menus
    $stmt = $db->query("SELECT * FROM `menus` WHERE `status` = 'active' AND `parent_id` IS NULL ORDER BY `sort_order` ASC");
    $parentMenus = $stmt->fetchAll();
} catch (Exception $e) {
    $parentMenus = [];
}

// Get current request URI path for active class highlighting
$currentRoute = trim($_GET['route'] ?? 'admin/dashboard', '/');
?>

<div id="sidebar-wrapper">
    <div class="sidebar-heading">
        <i class="fas fa-shield-halved text-primary me-2"></i>
        <span><?= sanitize($settings['website_name'] ?? 'Admin Panel') ?></span>
    </div>
    
    <div class="sidebar-nav">
        <?php foreach ($parentMenus as $parent): ?>
            <?php if ($parent['menu_url'] === '#'): ?>
                <!-- This is a parent dropdown menu category -->
                <?php
                // Fetch submenus
                try {
                    $stmt = $db->prepare("SELECT * FROM `menus` WHERE `status` = 'active' AND `parent_id` = ? ORDER BY `sort_order` ASC");
                    $stmt->execute([$parent['id']]);
                    $submenus = $stmt->fetchAll();
                } catch (Exception $e) {
                    $submenus = [];
                }
                
                // Filter submenus based on individual view permissions
                $allowedSubmenus = [];
                $hasActiveChild = false;
                
                foreach ($submenus as $sub) {
                    $module = resolve_menu_module($sub['menu_url']);
                    if ($module && has_permission($module, 'view')) {
                        $allowedSubmenus[] = $sub;
                        
                        // Check if current page matches this sub link
                        if (strpos($currentRoute, trim($sub['menu_url'], '/')) === 0) {
                            $hasActiveChild = true;
                        }
                    }
                }
                ?>
                
                <?php if (!empty($allowedSubmenus)): ?>
                    <!-- Render dropdown parent toggle -->
                    <a class="sidebar-link sidebar-dropdown-toggle <?= $hasActiveChild ? 'active' : '' ?>" 
                       data-bs-toggle="collapse" 
                       href="#submenu-<?= $parent['id'] ?>" 
                       role="button" 
                       aria-expanded="<?= $hasActiveChild ? 'true' : 'false' ?>" 
                       aria-controls="submenu-<?= $parent['id'] ?>">
                        <span>
                            <i class="<?= sanitize($parent['menu_icon']) ?>"></i>
                            <?= sanitize($parent['menu_name']) ?>
                        </span>
                        <i class="fas fa-chevron-down ms-auto dropdown-chevron-icon transition" style="font-size: 0.8rem; transform: <?= $hasActiveChild ? 'rotate(180deg)' : 'rotate(0deg)' ?>;"></i>
                    </a>
                    
                    <!-- Submenu items list -->
                    <ul class="sidebar-submenu collapse <?= $hasActiveChild ? 'show' : '' ?>" id="submenu-<?= $parent['id'] ?>">
                        <?php foreach ($allowedSubmenus as $sub): ?>
                            <?php 
                            $isSubActive = (strpos($currentRoute, trim($sub['menu_url'], '/')) === 0);
                            ?>
                            <li>
                                <a class="submenu-link <?= $isSubActive ? 'active fw-bold' : '' ?>" href="<?= BASE_URL . $sub['menu_url'] ?>">
                                    <i class="<?= sanitize($sub['menu_icon']) ?> me-2" style="font-size: 0.85rem;"></i>
                                    <?= sanitize($sub['menu_name']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

            <?php else: ?>
                <!-- Standalone single menu link (e.g. Dashboard) -->
                <?php
                $module = resolve_menu_module($parent['menu_url']);
                $isParentActive = (strpos($currentRoute, trim($parent['menu_url'], '/')) === 0);
                ?>
                <?php if ($module && has_permission($module, 'view')): ?>
                    <a href="<?= BASE_URL . $parent['menu_url'] ?>" class="sidebar-link <?= $isParentActive ? 'active' : '' ?>">
                        <i class="<?= sanitize($parent['menu_icon']) ?>"></i>
                        <?= sanitize($parent['menu_name']) ?>
                    </a>
                <?php endif; ?>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>

<script>
$(document).ready(function() {
    // Dynamic chevron rotate on collapse toggle
    $('.sidebar-dropdown-toggle').on('click', function() {
        const icon = $(this).find('.dropdown-chevron-icon');
        const isCollapsed = $(this).hasClass('collapsed');
        
        if (isCollapsed) {
            icon.css('transform', 'rotate(0deg)');
        } else {
            icon.css('transform', 'rotate(180deg)');
        }
    });
});
</script>
