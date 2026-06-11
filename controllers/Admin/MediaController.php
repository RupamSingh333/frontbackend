<?php
// controllers/Admin/MediaController.php

class MediaController extends Controller {

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            $this->json('error', 'Unauthorized. Please login again.');
        }
    }

    /**
     * Get a list of all images across upload directories (JSON API)
     */
    public function list() {
        $folders = ['banners', 'blogs', 'gallery', 'products', 'pages', 'team', 'settings'];
        $files = [];
        
        foreach ($folders as $folder) {
            $path = UPLOADS_DIR . '/' . $folder;
            if (is_dir($path)) {
                $images = glob($path . '/*.{jpg,jpeg,png,gif,webp,svg,JPG,JPEG,PNG,GIF,WEBP,SVG}', GLOB_BRACE);
                if ($images) {
                    foreach ($images as $img) {
                        $filename = basename($img);
                        $files[] = [
                            'folder' => $folder,
                            'filename' => $filename,
                            'url' => UPLOAD_URL . $folder . '/' . $filename,
                            'path' => $folder . '/' . $filename,
                            'size' => $this->formatSize(filesize($img)),
                            'date' => filemtime($img)
                        ];
                    }
                }
            }
        }

        // Sort by upload date desc (newest first)
        usort($files, function($a, $b) {
            return $b['date'] - $a['date'];
        });

        return $this->json('success', 'Files fetched.', ['files' => $files]);
    }

    /**
     * Handle AJAX file upload inside Media Manager
     */
    public function upload() {
        $this->validateMethod('POST');
        
        $module = $_POST['module'] ?? 'gallery';
        $allowedModules = ['banners', 'blogs', 'gallery', 'products', 'pages', 'team', 'settings'];
        
        if (!in_array($module, $allowedModules)) {
            $module = 'gallery';
        }

        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            return $this->json('error', 'No file uploaded or upload error.');
        }

        $file = $_FILES['file'];
        $maxSize = 5 * 1024 * 1024; // 5 MB limits
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
        
        // 1. File size check
        if ($file['size'] > $maxSize) {
            return $this->json('error', 'File size exceeds maximum 5MB limit.');
        }

        // 2. MIME and extension validation
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExts)) {
            return $this->json('error', 'Invalid file type. Only JPG, PNG, WEBP, GIF, and SVG allowed.');
        }

        // Validate MIME type
        $mime = mime_content_type($file['tmp_name']);
        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
        if (!in_array($mime, $allowedMimes)) {
            return $this->json('error', 'Security check failed. The file is not a valid image.');
        }

        // 3. Sanitize and build destination
        $safeName = slugify(pathinfo($file['name'], PATHINFO_FILENAME));
        $finalName = $safeName . '-' . time() . '.' . $ext;
        
        $destPath = UPLOADS_DIR . '/' . $module . '/' . $finalName;
        
        // Ensure folder exists
        if (!is_dir(UPLOADS_DIR . '/' . $module)) {
            mkdir(UPLOADS_DIR . '/' . $module, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $destPath)) {
            log_activity("Uploaded file {$finalName} to {$module}", 'Media Manager');
            return $this->json('success', 'File uploaded successfully.', [
                'filename' => $finalName,
                'path' => $module . '/' . $finalName,
                'url' => UPLOAD_URL . $module . '/' . $finalName
            ]);
        }

        return $this->json('error', 'Failed to save uploaded file.');
    }

    /**
     * Delete an image from media library (AJAX API)
     */
    public function delete() {
        $this->validateMethod('POST');
        
        $path = $_POST['path'] ?? '';
        if (empty($path)) {
            return $this->json('error', 'File path is required.');
        }

        // Prevent directory traversal attacks
        $path = str_replace(['../', '..\\'], '', $path);
        
        $parts = explode('/', $path);
        if (count($parts) !== 2) {
            return $this->json('error', 'Invalid target folder path.');
        }

        $folder = $parts[0];
        $filename = $parts[1];
        
        $allowedFolders = ['banners', 'blogs', 'gallery', 'products', 'pages', 'team', 'settings'];
        if (!in_array($folder, $allowedFolders)) {
            return $this->json('error', 'Invalid media directory.');
        }

        $fullPath = UPLOADS_DIR . '/' . $folder . '/' . $filename;
        
        if (file_exists($fullPath)) {
            // Check if user has permission to delete media
            // Since there is no explicit 'media' module in permissions table,
            // we will require the user to have 'delete' permission on the corresponding target module!
            if (!has_permission($folder, 'delete') && !has_permission('galleries', 'delete')) {
                return $this->json('error', 'You do not have permission to delete media files in this module.');
            }

            if (unlink($fullPath)) {
                log_activity("Deleted file {$filename} from {$folder}", 'Media Manager');
                return $this->json('success', 'Image deleted successfully.');
            }
        }

        return $this->json('error', 'File not found or already deleted.');
    }

    /**
     * Helper to format file sizes
     */
    private function formatSize($bytes) {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            return $bytes . ' bytes';
        } elseif ($bytes == 1) {
            return '1 byte';
        } else {
            return '0 bytes';
        }
    }
}
?>
