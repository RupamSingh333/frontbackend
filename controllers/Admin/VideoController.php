<?php
// controllers/Admin/VideoController.php

class VideoController extends Controller {

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            redirect('admin/login');
        }
    }

    public function index() {
        $db = Database::connect();
        $videos = $db->query("SELECT * FROM `videos` ORDER BY `id` DESC")->fetchAll();
        
        $this->render('admin/videos/index', [
            'pageTitle' => 'Video Manager',
            'videos' => $videos,
            'breadcrumbs' => ['Video Manager' => '']
        ]);
    }

    public function create() {
        $this->render('admin/videos/create', [
            'pageTitle' => 'Add Video Link',
            'breadcrumbs' => ['Video Manager' => 'admin/videos', 'Add Video' => '']
        ]);
    }

    public function store() {
        $this->validateMethod('POST');

        $title = $_POST['title'] ?? '';
        $video_url = $_POST['video_url'] ?? '';
        $thumbnail = $_POST['thumbnail'] ?? '';
        $status = $_POST['status'] ?? 'active';

        if (empty($title) || empty($video_url)) {
            return $this->json('error', 'Video Title and Video URL are required.');
        }

        // Clean and validate video URL (YouTube / Vimeo format)
        if (!filter_var($video_url, FILTER_VALIDATE_URL)) {
            return $this->json('error', 'Please enter a valid video URL.');
        }

        $db = Database::connect();
        $stmt = $db->prepare("
            INSERT INTO `videos` (`title`, `video_url`, `thumbnail`, `status`)
            VALUES (?, ?, ?, ?)
        ");
        $success = $stmt->execute([$title, $video_url, $thumbnail, $status]);

        if ($success) {
            log_activity("Created video link: {$title}", 'Videos');
            return $this->json('success', 'Video link saved successfully.', ['redirect' => BASE_URL . 'admin/videos']);
        }
        return $this->json('error', 'Failed to save video.');
    }

    public function edit() {
        $id = intval($_GET['id'] ?? 0);
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM `videos` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $video = $stmt->fetch();

        if (!$video) {
            redirect('admin/videos');
        }

        $this->render('admin/videos/edit', [
            'pageTitle' => 'Edit Video',
            'video' => $video,
            'breadcrumbs' => ['Video Manager' => 'admin/videos', 'Edit Video' => '']
        ]);
    }

    public function update() {
        $this->validateMethod('POST');

        $id = intval($_POST['id'] ?? 0);
        $title = $_POST['title'] ?? '';
        $video_url = $_POST['video_url'] ?? '';
        $thumbnail = $_POST['thumbnail'] ?? '';
        $status = $_POST['status'] ?? 'active';

        if (empty($title) || empty($video_url)) {
            return $this->json('error', 'Video Title and Video URL are required.');
        }

        if (!filter_var($video_url, FILTER_VALIDATE_URL)) {
            return $this->json('error', 'Please enter a valid video URL.');
        }

        $db = Database::connect();
        $stmt = $db->prepare("
            UPDATE `videos` 
            SET `title` = ?, `video_url` = ?, `thumbnail` = ?, `status` = ?
            WHERE `id` = ?
        ");
        $success = $stmt->execute([$title, $video_url, $thumbnail, $status, $id]);

        if ($success) {
            log_activity("Updated video link details: {$title}", 'Videos');
            return $this->json('success', 'Video link updated successfully.', ['redirect' => BASE_URL . 'admin/videos']);
        }
        return $this->json('error', 'Failed to update video.');
    }

    public function delete() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);

        $db = Database::connect();
        $stmt = $db->prepare("SELECT `title` FROM `videos` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $title = $stmt->fetchColumn();

        $stmt = $db->prepare("DELETE FROM `videos` WHERE `id` = ?");
        if ($stmt->execute([$id])) {
            log_activity("Deleted video link: {$title}", 'Videos');
            return $this->json('success', 'Video deleted successfully.');
        }
        return $this->json('error', 'Failed to delete video.');
    }

    public function toggleStatus() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        $db = Database::connect();
        $stmt = $db->prepare("UPDATE `videos` SET `status` = ? WHERE `id` = ?");
        if ($stmt->execute([$status, $id])) {
            $stmt = $db->prepare("SELECT `title` FROM `videos` WHERE `id` = ? LIMIT 1");
            $stmt->execute([$id]);
            $title = $stmt->fetchColumn();
            
            log_activity("Toggled video status {$title} to {$status}", 'Videos');
            return $this->json('success', "Video status updated to {$status}.");
        }
        return $this->json('error', 'Failed to update status.');
    }

    public function bulkDelete() {
        $this->validateMethod('POST');
        $ids = $_POST['ids'] ?? [];

        if (empty($ids)) {
            return $this->json('error', 'No videos selected.');
        }

        $ids = array_map('intval', $ids);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        
        $db = Database::connect();
        $stmt = $db->prepare("DELETE FROM `videos` WHERE `id` IN ($placeholders)");
        if ($stmt->execute($ids)) {
            log_activity("Bulk deleted video links. Count: " . count($ids), 'Videos');
            return $this->json('success', 'Selected videos deleted successfully.');
        }
        return $this->json('error', 'Failed to delete selected videos.');
    }
}
?>
