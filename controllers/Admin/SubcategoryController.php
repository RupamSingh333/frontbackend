<?php
// controllers/Admin/SubcategoryController.php

class SubcategoryController extends Controller {

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            redirect('admin/login');
        }
    }

    /**
     * List subcategories
     */
    public function index() {
        $db = Database::connect();
        $subcategories = $db->query("
            SELECT s.*, c.name as category_name 
            FROM `subcategories` s
            JOIN `categories` c ON s.category_id = c.id
            ORDER BY s.id DESC
        ")->fetchAll();
        
        $this->render('admin/subcategories/index', [
            'pageTitle' => 'Subcategory Manager',
            'subcategories' => $subcategories,
            'breadcrumbs' => ['Catalog' => '#', 'Subcategories' => '']
        ]);
    }

    /**
     * Show create form
     */
    public function create() {
        $db = Database::connect();
        $categories = $db->query("SELECT id, name FROM `categories` WHERE `status` = 'active' ORDER BY `name` ASC")->fetchAll();
        
        $this->render('admin/subcategories/create', [
            'pageTitle' => 'Add Subcategory',
            'categories' => $categories,
            'breadcrumbs' => ['Catalog' => '#', 'Subcategories' => 'admin/subcategories', 'Add Subcategory' => '']
        ]);
    }

    /**
     * Save subcategory
     */
    public function store() {
        $this->validateMethod('POST');

        $category_id = intval($_POST['category_id'] ?? 0);
        $name = $_POST['name'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $status = $_POST['status'] ?? 'active';

        if (empty($category_id) || empty($name)) {
            return $this->json('error', 'Category and Subcategory Name are required.');
        }

        if (empty($slug)) {
            $slug = slugify($name);
        } else {
            $slug = slugify($slug);
        }

        $db = Database::connect();
        
        // Check slug uniqueness per Category ID
        $stmt = $db->prepare("SELECT id FROM `subcategories` WHERE `category_id` = ? AND `slug` = ? LIMIT 1");
        $stmt->execute([$category_id, $slug]);
        if ($stmt->fetch()) {
            return $this->json('error', 'Subcategory slug is already in use under this category.');
        }

        $stmt = $db->prepare("
            INSERT INTO `subcategories` (`category_id`, `name`, `slug`, `status`)
            VALUES (?, ?, ?, ?)
        ");
        $success = $stmt->execute([$category_id, $name, $slug, $status]);

        if ($success) {
            log_activity("Created subcategory: {$name}", 'Subcategories');
            return $this->json('success', 'Subcategory created successfully.', ['redirect' => BASE_URL . 'admin/subcategories']);
        }
        return $this->json('error', 'Failed to create subcategory.');
    }

    /**
     * Show edit form
     */
    public function edit() {
        $id = intval($_GET['id'] ?? 0);
        $db = Database::connect();
        
        $stmt = $db->prepare("SELECT * FROM `subcategories` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $subcategory = $stmt->fetch();

        if (!$subcategory) {
            redirect('admin/subcategories');
        }

        $categories = $db->query("SELECT id, name FROM `categories` WHERE `status` = 'active' ORDER BY `name` ASC")->fetchAll();

        $this->render('admin/subcategories/edit', [
            'pageTitle' => 'Edit Subcategory',
            'subcategory' => $subcategory,
            'categories' => $categories,
            'breadcrumbs' => ['Catalog' => '#', 'Subcategories' => 'admin/subcategories', 'Edit Subcategory' => '']
        ]);
    }

    /**
     * Update details
     */
    public function update() {
        $this->validateMethod('POST');

        $id = intval($_POST['id'] ?? 0);
        $category_id = intval($_POST['category_id'] ?? 0);
        $name = $_POST['name'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $status = $_POST['status'] ?? 'active';

        if (empty($category_id) || empty($name)) {
            return $this->json('error', 'Category and Subcategory Name are required.');
        }

        if (empty($slug)) {
            $slug = slugify($name);
        } else {
            $slug = slugify($slug);
        }

        $db = Database::connect();
        
        // Check uniqueness per category excluding self
        $stmt = $db->prepare("SELECT id FROM `subcategories` WHERE `category_id` = ? AND `slug` = ? AND `id` != ? LIMIT 1");
        $stmt->execute([$category_id, $slug, $id]);
        if ($stmt->fetch()) {
            return $this->json('error', 'Subcategory slug is already in use under this category.');
        }

        $stmt = $db->prepare("
            UPDATE `subcategories` 
            SET `category_id` = ?, `name` = ?, `slug` = ?, `status` = ?
            WHERE `id` = ?
        ");
        $success = $stmt->execute([$category_id, $name, $slug, $status, $id]);

        if ($success) {
            log_activity("Updated subcategory: {$name}", 'Subcategories');
            return $this->json('success', 'Subcategory details updated successfully.', ['redirect' => BASE_URL . 'admin/subcategories']);
        }
        return $this->json('error', 'Failed to update subcategory.');
    }

    /**
     * Delete subcategory
     */
    public function delete() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);

        $db = Database::connect();
        // Check for child products
        $stmt = $db->prepare("SELECT COUNT(*) FROM `products` WHERE `subcategory_id` = ?");
        $stmt->execute([$id]);
        if ($stmt->fetchColumn() > 0) {
            return $this->json('error', 'Cannot delete subcategory because it contains products. Delete or reassign products first.');
        }

        $stmt = $db->prepare("SELECT `name` FROM `subcategories` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $name = $stmt->fetchColumn();

        $stmt = $db->prepare("DELETE FROM `subcategories` WHERE `id` = ?");
        if ($stmt->execute([$id])) {
            log_activity("Deleted subcategory: {$name}", 'Subcategories');
            return $this->json('success', 'Subcategory deleted successfully.');
        }
        return $this->json('error', 'Failed to delete subcategory.');
    }

    /**
     * Toggle status active/inactive
     */
    public function toggleStatus() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        $db = Database::connect();
        $stmt = $db->prepare("UPDATE `subcategories` SET `status` = ? WHERE `id` = ?");
        if ($stmt->execute([$status, $id])) {
            $stmt = $db->prepare("SELECT `name` FROM `subcategories` WHERE `id` = ? LIMIT 1");
            $stmt->execute([$id]);
            $name = $stmt->fetchColumn();
            
            log_activity("Toggled subcategory status {$name} to {$status}", 'Subcategories');
            return $this->json('success', "Subcategory status updated to {$status}.");
        }
        return $this->json('error', 'Failed to update status.');
    }

    /**
     * Bulk Delete subcategories
     */
    public function bulkDelete() {
        $this->validateMethod('POST');
        $ids = $_POST['ids'] ?? [];

        if (empty($ids)) {
            return $this->json('error', 'No subcategories selected.');
        }

        $ids = array_map('intval', $ids);
        
        $db = Database::connect();
        // Check each for child products
        foreach ($ids as $id) {
            $stmt = $db->prepare("SELECT COUNT(*) FROM `products` WHERE `subcategory_id` = ?");
            $stmt->execute([$id]);
            if ($stmt->fetchColumn() > 0) {
                return $this->json('error', 'One or more selected subcategories contain active products. Bulk delete aborted.');
            }
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $db->prepare("DELETE FROM `subcategories` WHERE `id` IN ($placeholders)");
        if ($stmt->execute($ids)) {
            log_activity("Bulk deleted subcategories. Count: " . count($ids), 'Subcategories');
            return $this->json('success', 'Selected subcategories deleted successfully.');
        }
        return $this->json('error', 'Failed to delete selected subcategories.');
    }

    /**
     * GET AJAX subcategories feed by category id
     */
    public function getByCategory() {
        $categoryId = intval($_GET['category_id'] ?? 0);
        
        if (empty($categoryId)) {
            return $this->json('success', 'No category ID provided.', ['subcategories' => []]);
        }

        $db = Database::connect();
        $stmt = $db->prepare("
            SELECT `id`, `name` 
            FROM `subcategories` 
            WHERE `category_id` = ? AND `status` = 'active' 
            ORDER BY `name` ASC
        ");
        $stmt->execute([$categoryId]);
        $subs = $stmt->fetchAll() ?: [];
        
        return $this->json('success', 'Subcategories loaded.', ['subcategories' => $subs]);
    }
}
?>
