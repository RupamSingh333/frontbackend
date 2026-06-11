<?php
// controllers/Admin/CategoryController.php

class CategoryController extends Controller {

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            redirect('admin/login');
        }
    }

    public function index() {
        $db = Database::connect();
        $categories = $db->query("SELECT * FROM `categories` ORDER BY `id` DESC")->fetchAll();
        
        $this->render('admin/categories/index', [
            'pageTitle' => 'Category Manager',
            'categories' => $categories,
            'breadcrumbs' => ['Catalog' => '#', 'Categories' => '']
        ]);
    }

    public function create() {
        $this->render('admin/categories/create', [
            'pageTitle' => 'Add Category',
            'breadcrumbs' => ['Catalog' => '#', 'Categories' => 'admin/categories', 'Add Category' => '']
        ]);
    }

    public function store() {
        $this->validateMethod('POST');

        $name = $_POST['name'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $image = $_POST['image'] ?? '';
        $status = $_POST['status'] ?? 'active';

        if (empty($name)) {
            return $this->json('error', 'Category Name is required.');
        }

        // Generate slug if empty
        if (empty($slug)) {
            $slug = slugify($name);
        } else {
            $slug = slugify($slug);
        }

        $db = Database::connect();
        // Check slug uniqueness
        $stmt = $db->prepare("SELECT id FROM `categories` WHERE `slug` = ? LIMIT 1");
        $stmt->execute([$slug]);
        if ($stmt->fetch()) {
            return $this->json('error', 'Slug is already in use by another category.');
        }

        $stmt = $db->prepare("
            INSERT INTO `categories` (`name`, `slug`, `image`, `status`)
            VALUES (?, ?, ?, ?)
        ");
        $success = $stmt->execute([$name, $slug, $image, $status]);

        if ($success) {
            log_activity("Created catalog category: {$name}", 'Categories');
            return $this->json('success', 'Category created successfully.', ['redirect' => BASE_URL . 'admin/categories']);
        }
        return $this->json('error', 'Failed to create category.');
    }

    public function edit() {
        $id = intval($_GET['id'] ?? 0);
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM `categories` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $category = $stmt->fetch();

        if (!$category) {
            redirect('admin/categories');
        }

        $this->render('admin/categories/edit', [
            'pageTitle' => 'Edit Category',
            'category' => $category,
            'breadcrumbs' => ['Catalog' => '#', 'Categories' => 'admin/categories', 'Edit Category' => '']
        ]);
    }

    public function update() {
        $this->validateMethod('POST');

        $id = intval($_POST['id'] ?? 0);
        $name = $_POST['name'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $image = $_POST['image'] ?? '';
        $status = $_POST['status'] ?? 'active';

        if (empty($name)) {
            return $this->json('error', 'Category Name is required.');
        }

        if (empty($slug)) {
            $slug = slugify($name);
        } else {
            $slug = slugify($slug);
        }

        $db = Database::connect();
        // Check slug uniqueness excluding self
        $stmt = $db->prepare("SELECT id FROM `categories` WHERE `slug` = ? AND `id` != ? LIMIT 1");
        $stmt->execute([$slug, $id]);
        if ($stmt->fetch()) {
            return $this->json('error', 'Slug is already in use by another category.');
        }

        $stmt = $db->prepare("
            UPDATE `categories` 
            SET `name` = ?, `slug` = ?, `image` = ?, `status` = ?
            WHERE `id` = ?
        ");
        $success = $stmt->execute([$name, $slug, $image, $status, $id]);

        if ($success) {
            log_activity("Updated category info: {$name}", 'Categories');
            return $this->json('success', 'Category updated successfully.', ['redirect' => BASE_URL . 'admin/categories']);
        }
        return $this->json('error', 'Failed to update category.');
    }

    public function delete() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);

        $db = Database::connect();
        
        // Check if category has products
        $stmt = $db->prepare("SELECT COUNT(*) FROM `products` WHERE `category_id` = ?");
        $stmt->execute([$id]);
        if ($stmt->fetchColumn() > 0) {
            return $this->json('error', 'Cannot delete category that contains products. Please delete or reassign products first.');
        }

        // Check if category has subcategories
        $stmt = $db->prepare("SELECT COUNT(*) FROM `subcategories` WHERE `category_id` = ?");
        $stmt->execute([$id]);
        if ($stmt->fetchColumn() > 0) {
            return $this->json('error', 'Cannot delete category that has active subcategories. Delete or reassign subcategories first.');
        }

        $stmt = $db->prepare("SELECT `name` FROM `categories` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $name = $stmt->fetchColumn();

        $stmt = $db->prepare("DELETE FROM `categories` WHERE `id` = ?");
        if ($stmt->execute([$id])) {
            log_activity("Deleted category: {$name}", 'Categories');
            return $this->json('success', 'Category deleted successfully.');
        }
        return $this->json('error', 'Failed to delete category.');
    }

    public function toggleStatus() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        $db = Database::connect();
        $stmt = $db->prepare("UPDATE `categories` SET `status` = ? WHERE `id` = ?");
        if ($stmt->execute([$status, $id])) {
            $stmt = $db->prepare("SELECT `name` FROM `categories` WHERE `id` = ? LIMIT 1");
            $stmt->execute([$id]);
            $name = $stmt->fetchColumn();
            
            log_activity("Toggled category status {$name} to {$status}", 'Categories');
            return $this->json('success', "Category status updated to {$status}.");
        }
        return $this->json('error', 'Failed to update status.');
    }

    public function bulkDelete() {
        $this->validateMethod('POST');
        $ids = $_POST['ids'] ?? [];

        if (empty($ids)) {
            return $this->json('error', 'No categories selected.');
        }

        $ids = array_map('intval', $ids);
        
        $db = Database::connect();
        // Check each category for products/subcategories
        foreach ($ids as $id) {
            $stmt = $db->prepare("SELECT COUNT(*) FROM `products` WHERE `category_id` = ?");
            $stmt->execute([$id]);
            if ($stmt->fetchColumn() > 0) {
                return $this->json('error', 'One or more selected categories contain active products. Bulk delete aborted.');
            }
            $stmt = $db->prepare("SELECT COUNT(*) FROM `subcategories` WHERE `category_id` = ?");
            $stmt->execute([$id]);
            if ($stmt->fetchColumn() > 0) {
                return $this->json('error', 'One or more selected categories contain subcategories. Bulk delete aborted.');
            }
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $db->prepare("DELETE FROM `categories` WHERE `id` IN ($placeholders)");
        if ($stmt->execute($ids)) {
            log_activity("Bulk deleted categories. Count: " . count($ids), 'Categories');
            return $this->json('success', 'Selected categories deleted successfully.');
        }
        return $this->json('error', 'Failed to delete selected categories.');
    }
}
?>
