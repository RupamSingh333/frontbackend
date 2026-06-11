<?php
// controllers/Admin/BlogController.php

class BlogController extends Controller {

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            redirect('admin/login');
        }
    }

    public function index() {
        $db = Database::connect();
        $blogs = $db->query("SELECT * FROM `blogs` ORDER BY `id` DESC")->fetchAll();
        
        $this->render('admin/blogs/index', [
            'pageTitle' => 'Blog Manager',
            'blogs' => $blogs,
            'breadcrumbs' => ['Blog Manager' => '']
        ]);
    }

    public function create() {
        $this->render('admin/blogs/create', [
            'pageTitle' => 'Add Blog Post',
            'breadcrumbs' => ['Blog Manager' => 'admin/blogs', 'Add Post' => '']
        ]);
    }

    public function store() {
        $this->validateMethod('POST');

        $title = $_POST['title'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $featured_image = $_POST['featured_image'] ?? '';
        $short_description = $_POST['short_description'] ?? '';
        $description = $_POST['description'] ?? '';
        $meta_title = $_POST['meta_title'] ?? '';
        $meta_keywords = $_POST['meta_keywords'] ?? '';
        $meta_description = $_POST['meta_description'] ?? '';
        $status = $_POST['status'] ?? 'active';

        if (empty($title) || empty($featured_image)) {
            return $this->json('error', 'Blog Title and Featured Image are required.');
        }

        if (empty($slug)) {
            $slug = slugify($title);
        } else {
            $slug = slugify($slug);
        }

        $db = Database::connect();
        // Check slug uniqueness
        $stmt = $db->prepare("SELECT id FROM `blogs` WHERE `slug` = ? LIMIT 1");
        $stmt->execute([$slug]);
        if ($stmt->fetch()) {
            return $this->json('error', 'Slug is already in use by another article.');
        }

        $stmt = $db->prepare("
            INSERT INTO `blogs` (`title`, `slug`, `featured_image`, `short_description`, `description`, `meta_title`, `meta_keywords`, `meta_description`, `status`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $success = $stmt->execute([$title, $slug, $featured_image, $short_description, $description, $meta_title, $meta_keywords, $meta_description, $status]);

        if ($success) {
            log_activity("Published blog post: {$title}", 'Blogs');
            return $this->json('success', 'Blog article published successfully.', ['redirect' => BASE_URL . 'admin/blogs']);
        }
        return $this->json('error', 'Failed to publish blog post.');
    }

    public function edit() {
        $id = intval($_GET['id'] ?? 0);
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM `blogs` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $blog = $stmt->fetch();

        if (!$blog) {
            redirect('admin/blogs');
        }

        $this->render('admin/blogs/edit', [
            'pageTitle' => 'Edit Blog Post',
            'blog' => $blog,
            'breadcrumbs' => ['Blog Manager' => 'admin/blogs', 'Edit Post' => '']
        ]);
    }

    public function update() {
        $this->validateMethod('POST');

        $id = intval($_POST['id'] ?? 0);
        $title = $_POST['title'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $featured_image = $_POST['featured_image'] ?? '';
        $short_description = $_POST['short_description'] ?? '';
        $description = $_POST['description'] ?? '';
        $meta_title = $_POST['meta_title'] ?? '';
        $meta_keywords = $_POST['meta_keywords'] ?? '';
        $meta_description = $_POST['meta_description'] ?? '';
        $status = $_POST['status'] ?? 'active';

        if (empty($title) || empty($featured_image)) {
            return $this->json('error', 'Blog Title and Featured Image are required.');
        }

        if (empty($slug)) {
            $slug = slugify($title);
        } else {
            $slug = slugify($slug);
        }

        $db = Database::connect();
        // Check slug uniqueness excluding self
        $stmt = $db->prepare("SELECT id FROM `blogs` WHERE `slug` = ? AND `id` != ? LIMIT 1");
        $stmt->execute([$slug, $id]);
        if ($stmt->fetch()) {
            return $this->json('error', 'Slug is already in use by another article.');
        }

        $stmt = $db->prepare("
            UPDATE `blogs` 
            SET `title` = ?, `slug` = ?, `featured_image` = ?, `short_description` = ?, `description` = ?, `meta_title` = ?, `meta_keywords` = ?, `meta_description` = ?, `status` = ?
            WHERE `id` = ?
        ");
        $success = $stmt->execute([$title, $slug, $featured_image, $short_description, $description, $meta_title, $meta_keywords, $meta_description, $status, $id]);

        if ($success) {
            log_activity("Updated blog details: {$title}", 'Blogs');
            return $this->json('success', 'Blog article updated successfully.', ['redirect' => BASE_URL . 'admin/blogs']);
        }
        return $this->json('error', 'Failed to update blog post.');
    }

    public function delete() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);

        $db = Database::connect();
        $stmt = $db->prepare("SELECT `title` FROM `blogs` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $title = $stmt->fetchColumn();

        $stmt = $db->prepare("DELETE FROM `blogs` WHERE `id` = ?");
        if ($stmt->execute([$id])) {
            log_activity("Deleted blog article: {$title}", 'Blogs');
            return $this->json('success', 'Blog post deleted successfully.');
        }
        return $this->json('error', 'Failed to delete blog.');
    }

    public function toggleStatus() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        $db = Database::connect();
        $stmt = $db->prepare("UPDATE `blogs` SET `status` = ? WHERE `id` = ?");
        if ($stmt->execute([$status, $id])) {
            $stmt = $db->prepare("SELECT `title` FROM `blogs` WHERE `id` = ? LIMIT 1");
            $stmt->execute([$id]);
            $title = $stmt->fetchColumn();
            
            log_activity("Toggled status of blog {$title} to {$status}", 'Blogs');
            return $this->json('success', "Blog status updated to {$status}.");
        }
        return $this->json('error', 'Failed to update status.');
    }

    public function bulkDelete() {
        $this->validateMethod('POST');
        $ids = $_POST['ids'] ?? [];

        if (empty($ids)) {
            return $this->json('error', 'No blog posts selected.');
        }

        $ids = array_map('intval', $ids);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        
        $db = Database::connect();
        $stmt = $db->prepare("DELETE FROM `blogs` WHERE `id` IN ($placeholders)");
        if ($stmt->execute($ids)) {
            log_activity("Bulk deleted blog posts. Count: " . count($ids), 'Blogs');
            return $this->json('success', 'Selected blog posts deleted successfully.');
        }
        return $this->json('error', 'Failed to delete selected blog posts.');
    }
}
?>
