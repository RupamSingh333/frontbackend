<?php
// controllers/Admin/BannerController.php

class BannerController extends Controller {

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            redirect('admin/login');
        }
    }

    /**
     * List Banners
     */
    public function index() {
        $db = Database::connect();
        $banners = $db->query("SELECT * FROM `banners` ORDER BY `sort_order` ASC, `id` DESC")->fetchAll();
        
        $this->render('admin/banners/index', [
            'pageTitle' => 'Banner Manager',
            'banners' => $banners,
            'breadcrumbs' => ['Banner Manager' => '']
        ]);
    }

    /**
     * Create Banner Form
     */
    public function create() {
        $this->render('admin/banners/create', [
            'pageTitle' => 'Add Banner',
            'breadcrumbs' => ['Banner Manager' => 'admin/banners', 'Add Banner' => '']
        ]);
    }

    /**
     * Save Banner Record
     */
    public function store() {
        $this->validateMethod('POST');
        
        $title = $_POST['title'] ?? '';
        $subtitle = $_POST['subtitle'] ?? '';
        $description = $_POST['description'] ?? '';
        $image = $_POST['image'] ?? '';
        $button_text = $_POST['button_text'] ?? '';
        $button_url = $_POST['button_url'] ?? '';
        $sort_order = intval($_POST['sort_order'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        if (empty($title) || empty($image)) {
            return $this->json('error', 'Title and Banner Image are required.');
        }

        $db = Database::connect();
        $stmt = $db->prepare("
            INSERT INTO `banners` (`title`, `subtitle`, `description`, `image`, `button_text`, `button_url`, `sort_order`, `status`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $success = $stmt->execute([$title, $subtitle, $description, $image, $button_text, $button_url, $sort_order, $status]);

        if ($success) {
            log_activity("Created banner: {$title}", 'Banners');
            return $this->json('success', 'Banner added successfully.', ['redirect' => BASE_URL . 'admin/banners']);
        }
        return $this->json('error', 'Failed to add banner.');
    }

    /**
     * Edit Banner Form
     */
    public function edit() {
        $id = intval($_GET['id'] ?? 0);
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM `banners` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $banner = $stmt->fetch();

        if (!$banner) {
            redirect('admin/banners');
        }

        $this->render('admin/banners/edit', [
            'pageTitle' => 'Edit Banner',
            'banner' => $banner,
            'breadcrumbs' => ['Banner Manager' => 'admin/banners', 'Edit Banner' => '']
        ]);
    }

    /**
     * Update Banner Record
     */
    public function update() {
        $this->validateMethod('POST');
        
        $id = intval($_POST['id'] ?? 0);
        $title = $_POST['title'] ?? '';
        $subtitle = $_POST['subtitle'] ?? '';
        $description = $_POST['description'] ?? '';
        $image = $_POST['image'] ?? '';
        $button_text = $_POST['button_text'] ?? '';
        $button_url = $_POST['button_url'] ?? '';
        $sort_order = intval($_POST['sort_order'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        if (empty($title) || empty($image)) {
            return $this->json('error', 'Title and Banner Image are required.');
        }

        $db = Database::connect();
        $stmt = $db->prepare("
            UPDATE `banners` 
            SET `title` = ?, `subtitle` = ?, `description` = ?, `image` = ?, `button_text` = ?, `button_url` = ?, `sort_order` = ?, `status` = ?
            WHERE `id` = ?
        ");
        $success = $stmt->execute([$title, $subtitle, $description, $image, $button_text, $button_url, $sort_order, $status, $id]);

        if ($success) {
            log_activity("Updated banner details: {$title}", 'Banners');
            return $this->json('success', 'Banner updated successfully.', ['redirect' => BASE_URL . 'admin/banners']);
        }
        return $this->json('error', 'Failed to update banner.');
    }

    /**
     * Delete Banner Record
     */
    public function delete() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);

        $db = Database::connect();
        $stmt = $db->prepare("SELECT `title` FROM `banners` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $title = $stmt->fetchColumn();

        $stmt = $db->prepare("DELETE FROM `banners` WHERE `id` = ?");
        if ($stmt->execute([$id])) {
            log_activity("Deleted banner: {$title}", 'Banners');
            return $this->json('success', 'Banner deleted successfully.');
        }
        return $this->json('error', 'Failed to delete banner.');
    }

    /**
     * Toggle Banner Status active/inactive
     */
    public function toggleStatus() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        $db = Database::connect();
        $stmt = $db->prepare("UPDATE `banners` SET `status` = ? WHERE `id` = ?");
        if ($stmt->execute([$status, $id])) {
            $stmt = $db->prepare("SELECT `title` FROM `banners` WHERE `id` = ? LIMIT 1");
            $stmt->execute([$id]);
            $title = $stmt->fetchColumn();
            
            log_activity("Toggled banner {$title} status to {$status}", 'Banners');
            return $this->json('success', "Banner status updated to {$status}.");
        }
        return $this->json('error', 'Failed to update status.');
    }

    /**
     * Bulk Delete Banners
     */
    public function bulkDelete() {
        $this->validateMethod('POST');
        $ids = $_POST['ids'] ?? [];

        if (empty($ids)) {
            return $this->json('error', 'No banners selected.');
        }

        $ids = array_map('intval', $ids);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        
        $db = Database::connect();
        $stmt = $db->prepare("DELETE FROM `banners` WHERE `id` IN ($placeholders)");
        if ($stmt->execute($ids)) {
            log_activity("Bulk deleted banners. Count: " . count($ids), 'Banners');
            return $this->json('success', 'Selected banners deleted successfully.');
        }
        return $this->json('error', 'Failed to delete selected banners.');
    }
}
?>
