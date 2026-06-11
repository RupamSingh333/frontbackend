<?php
// controllers/Admin/ProductController.php

class ProductController extends Controller {

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            redirect('admin/login');
        }
    }

    /**
     * List products
     */
    public function index() {
        $db = Database::connect();
        $products = $db->query("
            SELECT p.*, c.name as category_name, s.name as subcategory_name 
            FROM `products` p
            JOIN `categories` c ON p.category_id = c.id
            LEFT JOIN `subcategories` s ON p.subcategory_id = s.id
            ORDER BY p.id DESC
        ")->fetchAll();
        
        $this->render('admin/products/index', [
            'pageTitle' => 'Product Manager',
            'products' => $products,
            'breadcrumbs' => ['Catalog' => '#', 'Products' => '']
        ]);
    }

    /**
     * Show create form
     */
    public function create() {
        $db = Database::connect();
        $categories = $db->query("SELECT id, name FROM `categories` WHERE `status` = 'active' ORDER BY `name` ASC")->fetchAll();
        
        $this->render('admin/products/create', [
            'pageTitle' => 'Add Product',
            'categories' => $categories,
            'breadcrumbs' => ['Catalog' => '#', 'Products' => 'admin/products', 'Add Product' => '']
        ]);
    }

    /**
     * Save product record
     */
    public function store() {
        $this->validateMethod('POST');

        $category_id = intval($_POST['category_id'] ?? 0);
        $subcategory_id = $_POST['subcategory_id'] !== '' ? intval($_POST['subcategory_id']) : null;
        $name = $_POST['name'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $image = $_POST['image'] ?? '';
        $short_description = $_POST['short_description'] ?? '';
        $full_description = $_POST['full_description'] ?? '';
        $price = floatval($_POST['price'] ?? 0.00);
        $featured = isset($_POST['featured']) ? 1 : 0;
        $status = $_POST['status'] ?? 'active';
        
        $gallery_images = $_POST['gallery_images'] ?? []; // Array of image paths from media manager

        if (empty($category_id) || empty($name) || empty($image)) {
            return $this->json('error', 'Category, Product Name, and Product Image are required.');
        }

        if (empty($slug)) {
            $slug = slugify($name);
        } else {
            $slug = slugify($slug);
        }

        $db = Database::connect();
        
        // Validate unique slug
        $stmt = $db->prepare("SELECT id FROM `products` WHERE `slug` = ? LIMIT 1");
        $stmt->execute([$slug]);
        if ($stmt->fetch()) {
            return $this->json('error', 'Slug is already in use by another product.');
        }

        try {
            $db->beginTransaction();

            $stmt = $db->prepare("
                INSERT INTO `products` (`category_id`, `subcategory_id`, `name`, `slug`, `image`, `short_description`, `full_description`, `price`, `featured`, `status`)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$category_id, $subcategory_id, $name, $slug, $image, $short_description, $full_description, $price, $featured, $status]);
            $productId = $db->lastInsertId();

            // Insert gallery images
            if (!empty($gallery_images)) {
                $stmt = $db->prepare("INSERT INTO `product_images` (`product_id`, `image`) VALUES (?, ?)");
                foreach ($gallery_images as $img) {
                    if (!empty($img)) {
                        $stmt->execute([$productId, $img]);
                    }
                }
            }

            $db->commit();
            log_activity("Created product: {$name}", 'Products');
            return $this->json('success', 'Product created successfully.', ['redirect' => BASE_URL . 'admin/products']);

        } catch (Exception $e) {
            $db->rollBack();
            return $this->json('error', 'Database operation failed: ' . $e->getMessage());
        }
    }

    /**
     * Show edit form
     */
    public function edit() {
        $id = intval($_GET['id'] ?? 0);
        $db = Database::connect();
        
        // Fetch product
        $stmt = $db->prepare("SELECT * FROM `products` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $product = $stmt->fetch();

        if (!$product) {
            redirect('admin/products');
        }

        // Fetch categories
        $categories = $db->query("SELECT id, name FROM `categories` WHERE `status` = 'active' ORDER BY `name` ASC")->fetchAll();
        
        // Fetch subcategories for this category
        $stmt = $db->prepare("SELECT id, name FROM `subcategories` WHERE `category_id` = ? AND `status` = 'active' ORDER BY `name` ASC");
        $stmt->execute([$product['category_id']]);
        $subcategories = $stmt->fetchAll();

        // Fetch gallery images
        $stmt = $db->prepare("SELECT * FROM `product_images` WHERE `product_id` = ? ORDER BY `id` ASC");
        $stmt->execute([$id]);
        $gallery = $stmt->fetchAll();

        $this->render('admin/products/edit', [
            'pageTitle' => 'Edit Product',
            'product' => $product,
            'categories' => $categories,
            'subcategories' => $subcategories,
            'gallery' => $gallery,
            'breadcrumbs' => ['Catalog' => '#', 'Products' => 'admin/products', 'Edit Product' => '']
        ]);
    }

    /**
     * Update product details
     */
    public function update() {
        $this->validateMethod('POST');

        $id = intval($_POST['id'] ?? 0);
        $category_id = intval($_POST['category_id'] ?? 0);
        $subcategory_id = $_POST['subcategory_id'] !== '' ? intval($_POST['subcategory_id']) : null;
        $name = $_POST['name'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $image = $_POST['image'] ?? '';
        $short_description = $_POST['short_description'] ?? '';
        $full_description = $_POST['full_description'] ?? '';
        $price = floatval($_POST['price'] ?? 0.00);
        $featured = isset($_POST['featured']) ? 1 : 0;
        $status = $_POST['status'] ?? 'active';
        
        $gallery_images = $_POST['gallery_images'] ?? [];

        if (empty($category_id) || empty($name) || empty($image)) {
            return $this->json('error', 'Category, Product Name, and Product Image are required.');
        }

        if (empty($slug)) {
            $slug = slugify($name);
        } else {
            $slug = slugify($slug);
        }

        $db = Database::connect();
        
        // Validate unique slug excluding self
        $stmt = $db->prepare("SELECT id FROM `products` WHERE `slug` = ? AND `id` != ? LIMIT 1");
        $stmt->execute([$slug, $id]);
        if ($stmt->fetch()) {
            return $this->json('error', 'Slug is already in use by another product.');
        }

        try {
            $db->beginTransaction();

            $stmt = $db->prepare("
                UPDATE `products` 
                SET `category_id` = ?, `subcategory_id` = ?, `name` = ?, `slug` = ?, `image` = ?, `short_description` = ?, `full_description` = ?, `price` = ?, `featured` = ?, `status` = ?
                WHERE `id` = ?
            ");
            $stmt->execute([$category_id, $subcategory_id, $name, $slug, $image, $short_description, $full_description, $price, $featured, $status, $id]);

            // Clear old gallery
            $stmt = $db->prepare("DELETE FROM `product_images` WHERE `product_id` = ?");
            $stmt->execute([$id]);

            // Insert new gallery items
            if (!empty($gallery_images)) {
                $stmt = $db->prepare("INSERT INTO `product_images` (`product_id`, `image`) VALUES (?, ?)");
                foreach ($gallery_images as $img) {
                    if (!empty($img)) {
                        $stmt->execute([$id, $img]);
                    }
                }
            }

            $db->commit();
            log_activity("Updated product details: {$name}", 'Products');
            return $this->json('success', 'Product updated successfully.', ['redirect' => BASE_URL . 'admin/products']);

        } catch (Exception $e) {
            $db->rollBack();
            return $this->json('error', 'Failed to save updates: ' . $e->getMessage());
        }
    }

    /**
     * Delete product
     */
    public function delete() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);

        $db = Database::connect();
        $stmt = $db->prepare("SELECT `name` FROM `products` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $name = $stmt->fetchColumn();

        // Delete (cascades automatically for product_images table if configured, but let's clear it explicitly too)
        try {
            $db->beginTransaction();
            
            $stmt = $db->prepare("DELETE FROM `product_images` WHERE `product_id` = ?");
            $stmt->execute([$id]);
            
            $stmt = $db->prepare("DELETE FROM `products` WHERE `id` = ?");
            $stmt->execute([$id]);
            
            $db->commit();
            log_activity("Deleted product: {$name}", 'Products');
            return $this->json('success', 'Product deleted successfully.');
        } catch (Exception $e) {
            $db->rollBack();
            return $this->json('error', 'Failed to delete product: ' . $e->getMessage());
        }
    }

    /**
     * Toggle product status active/inactive
     */
    public function toggleStatus() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        $db = Database::connect();
        $stmt = $db->prepare("UPDATE `products` SET `status` = ? WHERE `id` = ?");
        if ($stmt->execute([$status, $id])) {
            $stmt = $db->prepare("SELECT `name` FROM `products` WHERE `id` = ? LIMIT 1");
            $stmt->execute([$id]);
            $name = $stmt->fetchColumn();
            
            log_activity("Toggled product status {$name} to {$status}", 'Products');
            return $this->json('success', "Product status updated to {$status}.");
        }
        return $this->json('error', 'Failed to update status.');
    }

    /**
     * Bulk Delete products
     */
    public function bulkDelete() {
        $this->validateMethod('POST');
        $ids = $_POST['ids'] ?? [];

        if (empty($ids)) {
            return $this->json('error', 'No products selected.');
        }

        $ids = array_map('intval', $ids);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        
        $db = Database::connect();
        try {
            $db->beginTransaction();
            
            // Delete gallery items
            $stmt = $db->prepare("DELETE FROM `product_images` WHERE `product_id` IN ($placeholders)");
            $stmt->execute($ids);
            
            // Delete products
            $stmt = $db->prepare("DELETE FROM `products` WHERE `id` IN ($placeholders)");
            $stmt->execute($ids);
            
            $db->commit();
            log_activity("Bulk deleted products. Count: " . count($ids), 'Products');
            return $this->json('success', 'Selected products deleted successfully.');
        } catch (Exception $e) {
            $db->rollBack();
            return $this->json('error', 'Failed to delete selected products.');
        }
    }
}
?>
