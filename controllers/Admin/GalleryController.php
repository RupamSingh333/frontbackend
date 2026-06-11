<?php
// controllers/Admin/GalleryController.php

class GalleryController extends Controller {

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            redirect('admin/login');
        }
    }

    /**
     * List gallery items
     */
    public function index() {
        $db = Database::connect();
        $items = $db->query("SELECT * FROM `galleries` ORDER BY `id` DESC")->fetchAll();
        
        $this->render('admin/galleries/index', [
            'pageTitle' => 'Gallery Manager',
            'items' => $items,
            'breadcrumbs' => ['Gallery Manager' => '']
        ]);
    }

    /**
     * Show gallery create form
     */
    public function create() {
        $this->render('admin/galleries/create', [
            'pageTitle' => 'Add Gallery Images',
            'breadcrumbs' => ['Gallery Manager' => 'admin/galleries', 'Add Images' => '']
        ]);
    }

    /**
     * Save gallery images (Single and Multiple options)
     */
    public function store() {
        $this->validateMethod('POST');
        
        $uploadType = $_POST['upload_type'] ?? 'single';
        $category = $_POST['category'] ?? 'General';
        $status = $_POST['status'] ?? 'active';
        
        $db = Database::connect();

        if ($uploadType === 'single') {
            // 1. Single Image Mode via Media Manager Selection
            $title = $_POST['title'] ?? '';
            $image = $_POST['image'] ?? '';

            if (empty($image)) {
                return $this->json('error', 'Please select a gallery image.');
            }

            $stmt = $db->prepare("
                INSERT INTO `galleries` (`title`, `category`, `image`, `status`)
                VALUES (?, ?, ?, ?)
            ");
            $success = $stmt->execute([$title ?: basename($image), $category, $image, $status]);
            
            if ($success) {
                log_activity("Added single gallery image: " . basename($image), 'Galleries');
                return $this->json('success', 'Gallery image saved successfully.', ['redirect' => BASE_URL . 'admin/galleries']);
            }
            return $this->json('error', 'Failed to save gallery item.');

        } else {
            // 2. Multiple File Upload Mode
            if (!isset($_FILES['files']) || empty($_FILES['files']['name'][0])) {
                return $this->json('error', 'Please select at least one file to upload.');
            }

            $files = $_FILES['files'];
            $fileCount = count($files['name']);
            $maxSize = 5 * 1024 * 1024;
            $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
            
            $uploadedCount = 0;
            $errors = [];

            for ($i = 0; $i < $fileCount; $i++) {
                if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                    $errors[] = "File '{$files['name'][$i]}' failed to upload.";
                    continue;
                }

                if ($files['size'][$i] > $maxSize) {
                    $errors[] = "File '{$files['name'][$i]}' exceeds maximum 5MB size limit.";
                    continue;
                }

                $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
                if (!in_array($ext, $allowedExts)) {
                    $errors[] = "File '{$files['name'][$i]}' has an invalid extension.";
                    continue;
                }

                // Move file
                $safeName = slugify(pathinfo($files['name'][$i], PATHINFO_FILENAME));
                $finalName = $safeName . '-' . time() . '-' . rand(100, 999) . '.' . $ext;
                $destPath = UPLOADS_DIR . '/gallery/' . $finalName;

                if (move_uploaded_file($files['tmp_name'][$i], $destPath)) {
                    $imagePath = 'gallery/' . $finalName;
                    $title = pathinfo($files['name'][$i], PATHINFO_FILENAME);

                    $stmt = $db->prepare("
                        INSERT INTO `galleries` (`title`, `category`, `image`, `status`)
                        VALUES (?, ?, ?, ?)
                    ");
                    $stmt->execute([$title, $category, $imagePath, $status]);
                    $uploadedCount++;
                } else {
                    $errors[] = "Failed to save file '{$files['name'][$i]}'.";
                }
            }

            log_activity("Bulk uploaded {$uploadedCount} images to gallery", 'Galleries');

            if ($uploadedCount > 0) {
                $msg = "Successfully uploaded {$uploadedCount} images.";
                if (!empty($errors)) {
                    $msg .= " Some errors occurred:\n" . implode("\n", $errors);
                }
                return $this->json('success', $msg, ['redirect' => BASE_URL . 'admin/galleries']);
            }
            
            return $this->json('error', 'All files failed to upload. ' . implode(' ', $errors));
        }
    }

    /**
     * Show edit form
     */
    public function edit() {
        $id = intval($_GET['id'] ?? 0);
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM `galleries` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $item = $stmt->fetch();

        if (!$item) {
            redirect('admin/galleries');
        }

        $this->render('admin/galleries/edit', [
            'pageTitle' => 'Edit Gallery Item',
            'item' => $item,
            'breadcrumbs' => ['Gallery Manager' => 'admin/galleries', 'Edit Item' => '']
        ]);
    }

    /**
     * Update details
     */
    public function update() {
        $this->validateMethod('POST');

        $id = intval($_POST['id'] ?? 0);
        $title = $_POST['title'] ?? '';
        $category = $_POST['category'] ?? 'General';
        $image = $_POST['image'] ?? '';
        $status = $_POST['status'] ?? 'active';

        if (empty($title) || empty($image)) {
            return $this->json('error', 'Title and Image are required.');
        }

        $db = Database::connect();
        $stmt = $db->prepare("
            UPDATE `galleries` 
            SET `title` = ?, `category` = ?, `image` = ?, `status` = ?
            WHERE `id` = ?
        ");
        $success = $stmt->execute([$title, $category, $image, $status, $id]);

        if ($success) {
            log_activity("Updated gallery image details: {$title}", 'Galleries');
            return $this->json('success', 'Gallery details saved successfully.', ['redirect' => BASE_URL . 'admin/galleries']);
        }
        return $this->json('error', 'Failed to update details.');
    }

    /**
     * Delete item
     */
    public function delete() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);

        $db = Database::connect();
        $stmt = $db->prepare("SELECT `title` FROM `galleries` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $title = $stmt->fetchColumn();

        $stmt = $db->prepare("DELETE FROM `galleries` WHERE `id` = ?");
        if ($stmt->execute([$id])) {
            log_activity("Deleted gallery image: {$title}", 'Galleries');
            return $this->json('success', 'Gallery item deleted successfully.');
        }
        return $this->json('error', 'Failed to delete item.');
    }

    /**
     * Toggle status active/inactive
     */
    public function toggleStatus() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        $db = Database::connect();
        $stmt = $db->prepare("UPDATE `galleries` SET `status` = ? WHERE `id` = ?");
        if ($stmt->execute([$status, $id])) {
            $stmt = $db->prepare("SELECT `title` FROM `galleries` WHERE `id` = ? LIMIT 1");
            $stmt->execute([$id]);
            $title = $stmt->fetchColumn();
            
            log_activity("Toggled gallery image {$title} status to {$status}", 'Galleries');
            return $this->json('success', "Image status updated to {$status}.");
        }
        return $this->json('error', 'Failed to update status.');
    }

    /**
     * Bulk Delete items
     */
    public function bulkDelete() {
        $this->validateMethod('POST');
        $ids = $_POST['ids'] ?? [];

        if (empty($ids)) {
            return $this->json('error', 'No images selected.');
        }

        $ids = array_map('intval', $ids);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        
        $db = Database::connect();
        $stmt = $db->prepare("DELETE FROM `galleries` WHERE `id` IN ($placeholders)");
        if ($stmt->execute($ids)) {
            log_activity("Bulk deleted gallery images. Count: " . count($ids), 'Galleries');
            return $this->json('success', 'Selected gallery items deleted successfully.');
        }
        return $this->json('error', 'Failed to delete selected items.');
    }
}
?>
