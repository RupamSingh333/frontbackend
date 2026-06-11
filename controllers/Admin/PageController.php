<?php
// controllers/Admin/PageController.php

class PageController extends Controller {

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            redirect('admin/login');
        }
    }

    /**
     * List pages
     */
    public function index() {
        $db = Database::connect();
        $pages = $db->query("SELECT * FROM `pages` ORDER BY `id` DESC")->fetchAll();
        
        $this->render('admin/pages/index', [
            'pageTitle' => 'Pages Manager',
            'pages' => $pages,
            'breadcrumbs' => ['Pages Manager' => '']
        ]);
    }

    /**
     * Show create page form
     */
    public function create() {
        $this->render('admin/pages/create', [
            'pageTitle' => 'Create Custom Page',
            'breadcrumbs' => ['Pages Manager' => 'admin/pages', 'Create Page' => '']
        ]);
    }

    /**
     * Save dynamic page
     */
    public function store() {
        $this->validateMethod('POST');

        $title = $_POST['title'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $banner_image = $_POST['banner_image'] ?? '';
        $content = $_POST['content'] ?? '';
        $meta_title = $_POST['meta_title'] ?? '';
        $meta_keywords = $_POST['meta_keywords'] ?? '';
        $meta_description = $_POST['meta_description'] ?? '';
        $status = $_POST['status'] ?? 'active';

        if (empty($title)) {
            return $this->json('error', 'Page Title is required.');
        }

        if (empty($slug)) {
            $slug = slugify($title);
        } else {
            $slug = slugify($slug);
        }

        // Prevent taking key reserved administrative routes
        $reserved = ['admin', 'index.php', 'uploads', 'assets', 'config', 'helpers', 'controllers', 'models', 'views', 'middleware', 'submit-contact'];
        if (in_array($slug, $reserved) || strpos($slug, 'admin/') === 0) {
            return $this->json('error', "The slug '{$slug}' is reserved by the system.");
        }

        $db = Database::connect();
        
        // Check slug uniqueness
        $stmt = $db->prepare("SELECT id FROM `pages` WHERE `slug` = ? LIMIT 1");
        $stmt->execute([$slug]);
        if ($stmt->fetch()) {
            return $this->json('error', 'Slug is already in use by another custom page.');
        }

        $stmt = $db->prepare("
            INSERT INTO `pages` (`title`, `slug`, `banner_image`, `content`, `meta_title`, `meta_keywords`, `meta_description`, `status`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $success = $stmt->execute([$title, $slug, $banner_image, $content, $meta_title, $meta_keywords, $meta_description, $status]);

        if ($success) {
            log_activity("Created dynamic page: {$title}", 'Pages');
            return $this->json('success', 'Custom page created successfully.', ['redirect' => BASE_URL . 'admin/pages']);
        }
        return $this->json('error', 'Failed to create page.');
    }

    /**
     * Show edit form
     */
    public function edit() {
        $id = intval($_GET['id'] ?? 0);
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM `pages` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $page = $stmt->fetch();

        if (!$page) {
            redirect('admin/pages');
        }

        $this->render('admin/pages/edit', [
            'pageTitle' => 'Edit Custom Page',
            'page' => $page,
            'breadcrumbs' => ['Pages Manager' => 'admin/pages', 'Edit Page' => '']
        ]);
    }

    /**
     * Update dynamic page
     */
    public function update() {
        $this->validateMethod('POST');

        $id = intval($_POST['id'] ?? 0);
        $title = $_POST['title'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $banner_image = $_POST['banner_image'] ?? '';
        $content = $_POST['content'] ?? '';
        $meta_title = $_POST['meta_title'] ?? '';
        $meta_keywords = $_POST['meta_keywords'] ?? '';
        $meta_description = $_POST['meta_description'] ?? '';
        $status = $_POST['status'] ?? 'active';

        if (empty($title)) {
            return $this->json('error', 'Page Title is required.');
        }

        if (empty($slug)) {
            $slug = slugify($title);
        } else {
            $slug = slugify($slug);
        }

        $reserved = ['admin', 'index.php', 'uploads', 'assets', 'config', 'helpers', 'controllers', 'models', 'views', 'middleware', 'submit-contact'];
        if (in_array($slug, $reserved) || strpos($slug, 'admin/') === 0) {
            return $this->json('error', "The slug '{$slug}' is reserved by the system.");
        }

        $db = Database::connect();
        // Check slug uniqueness excluding self
        $stmt = $db->prepare("SELECT id FROM `pages` WHERE `slug` = ? AND `id` != ? LIMIT 1");
        $stmt->execute([$slug, $id]);
        if ($stmt->fetch()) {
            return $this->json('error', 'Slug is already in use by another custom page.');
        }

        $stmt = $db->prepare("
            UPDATE `pages` 
            SET `title` = ?, `slug` = ?, `banner_image` = ?, `content` = ?, `meta_title` = ?, `meta_keywords` = ?, `meta_description` = ?, `status` = ?
            WHERE `id` = ?
        ");
        $success = $stmt->execute([$title, $slug, $banner_image, $content, $meta_title, $meta_keywords, $meta_description, $status, $id]);

        if ($success) {
            log_activity("Updated dynamic page info: {$title}", 'Pages');
            return $this->json('success', 'Custom page updated successfully.', ['redirect' => BASE_URL . 'admin/pages']);
        }
        return $this->json('error', 'Failed to update page.');
    }

    /**
     * Delete page
     */
    public function delete() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);

        $db = Database::connect();
        $stmt = $db->prepare("SELECT `title` FROM `pages` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $title = $stmt->fetchColumn();

        $stmt = $db->prepare("DELETE FROM `pages` WHERE `id` = ?");
        if ($stmt->execute([$id])) {
            log_activity("Deleted dynamic page: {$title}", 'Pages');
            return $this->json('success', 'Page deleted successfully.');
        }
        return $this->json('error', 'Failed to delete page.');
    }

    /**
     * Toggle status active/inactive
     */
    public function toggleStatus() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        $db = Database::connect();
        $stmt = $db->prepare("UPDATE `pages` SET `status` = ? WHERE `id` = ?");
        if ($stmt->execute([$status, $id])) {
            $stmt = $db->prepare("SELECT `title` FROM `pages` WHERE `id` = ? LIMIT 1");
            $stmt->execute([$id]);
            $title = $stmt->fetchColumn();
            
            log_activity("Toggled page status {$title} to {$status}", 'Pages');
            return $this->json('success', "Page status updated to {$status}.");
        }
        return $this->json('error', 'Failed to update status.');
    }

    /**
     * Bulk Delete pages
     */
    public function bulkDelete() {
        $this->validateMethod('POST');
        $ids = $_POST['ids'] ?? [];

        if (empty($ids)) {
            return $this->json('error', 'No pages selected.');
        }

        $ids = array_map('intval', $ids);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        
        $db = Database::connect();
        $stmt = $db->prepare("DELETE FROM `pages` WHERE `id` IN ($placeholders)");
        if ($stmt->execute($ids)) {
            log_activity("Bulk deleted dynamic pages. Count: " . count($ids), 'Pages');
            return $this->json('success', 'Selected pages deleted successfully.');
        }
        return $this->json('error', 'Failed to delete selected pages.');
    }
}
?>
