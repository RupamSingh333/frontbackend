<?php
// controllers/Admin/TestimonialController.php

class TestimonialController extends Controller {

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            redirect('admin/login');
        }
    }

    public function index() {
        $db = Database::connect();
        $testimonials = $db->query("SELECT * FROM `testimonials` ORDER BY `id` DESC")->fetchAll();
        
        $this->render('admin/testimonials/index', [
            'pageTitle' => 'Testimonial Manager',
            'testimonials' => $testimonials,
            'breadcrumbs' => ['Testimonials' => '']
        ]);
    }

    public function create() {
        $this->render('admin/testimonials/create', [
            'pageTitle' => 'Add Testimonial',
            'breadcrumbs' => ['Testimonials' => 'admin/testimonials', 'Add Testimonial' => '']
        ]);
    }

    public function store() {
        $this->validateMethod('POST');

        $name = $_POST['name'] ?? '';
        $designation = $_POST['designation'] ?? '';
        $company = $_POST['company'] ?? '';
        $message = $_POST['message'] ?? '';
        $image = $_POST['image'] ?? '';
        $rating = intval($_POST['rating'] ?? 5);
        $status = $_POST['status'] ?? 'active';

        if (empty($name) || empty($message)) {
            return $this->json('error', 'Name and Message are required.');
        }

        $db = Database::connect();
        $stmt = $db->prepare("
            INSERT INTO `testimonials` (`name`, `designation`, `company`, `message`, `image`, `rating`, `status`)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $success = $stmt->execute([$name, $designation, $company, $message, $image, $rating, $status]);

        if ($success) {
            log_activity("Created testimonial for: {$name}", 'Testimonials');
            return $this->json('success', 'Testimonial added successfully.', ['redirect' => BASE_URL . 'admin/testimonials']);
        }
        return $this->json('error', 'Failed to add testimonial.');
    }

    public function edit() {
        $id = intval($_GET['id'] ?? 0);
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM `testimonials` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $testimonial = $stmt->fetch();

        if (!$testimonial) {
            redirect('admin/testimonials');
        }

        $this->render('admin/testimonials/edit', [
            'pageTitle' => 'Edit Testimonial',
            'testimonial' => $testimonial,
            'breadcrumbs' => ['Testimonials' => 'admin/testimonials', 'Edit Testimonial' => '']
        ]);
    }

    public function update() {
        $this->validateMethod('POST');

        $id = intval($_POST['id'] ?? 0);
        $name = $_POST['name'] ?? '';
        $designation = $_POST['designation'] ?? '';
        $company = $_POST['company'] ?? '';
        $message = $_POST['message'] ?? '';
        $image = $_POST['image'] ?? '';
        $rating = intval($_POST['rating'] ?? 5);
        $status = $_POST['status'] ?? 'active';

        if (empty($name) || empty($message)) {
            return $this->json('error', 'Name and Message are required.');
        }

        $db = Database::connect();
        $stmt = $db->prepare("
            UPDATE `testimonials` 
            SET `name` = ?, `designation` = ?, `company` = ?, `message` = ?, `image` = ?, `rating` = ?, `status` = ?
            WHERE `id` = ?
        ");
        $success = $stmt->execute([$name, $designation, $company, $message, $image, $rating, $status, $id]);

        if ($success) {
            log_activity("Updated testimonial: {$name}", 'Testimonials');
            return $this->json('success', 'Testimonial updated successfully.', ['redirect' => BASE_URL . 'admin/testimonials']);
        }
        return $this->json('error', 'Failed to update testimonial.');
    }

    public function delete() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);

        $db = Database::connect();
        $stmt = $db->prepare("SELECT `name` FROM `testimonials` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $name = $stmt->fetchColumn();

        $stmt = $db->prepare("DELETE FROM `testimonials` WHERE `id` = ?");
        if ($stmt->execute([$id])) {
            log_activity("Deleted testimonial: {$name}", 'Testimonials');
            return $this->json('success', 'Testimonial deleted successfully.');
        }
        return $this->json('error', 'Failed to delete testimonial.');
    }

    public function toggleStatus() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        $db = Database::connect();
        $stmt = $db->prepare("UPDATE `testimonials` SET `status` = ? WHERE `id` = ?");
        if ($stmt->execute([$status, $id])) {
            $stmt = $db->prepare("SELECT `name` FROM `testimonials` WHERE `id` = ? LIMIT 1");
            $stmt->execute([$id]);
            $name = $stmt->fetchColumn();
            
            log_activity("Toggled status of testimonial {$name} to {$status}", 'Testimonials');
            return $this->json('success', "Testimonial is now {$status}.");
        }
        return $this->json('error', 'Failed to update status.');
    }

    public function bulkDelete() {
        $this->validateMethod('POST');
        $ids = $_POST['ids'] ?? [];

        if (empty($ids)) {
            return $this->json('error', 'No testimonials selected.');
        }

        $ids = array_map('intval', $ids);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        
        $db = Database::connect();
        $stmt = $db->prepare("DELETE FROM `testimonials` WHERE `id` IN ($placeholders)");
        if ($stmt->execute($ids)) {
            log_activity("Bulk deleted testimonials. Count: " . count($ids), 'Testimonials');
            return $this->json('success', 'Selected testimonials deleted successfully.');
        }
        return $this->json('error', 'Failed to delete selected testimonials.');
    }
}
?>
