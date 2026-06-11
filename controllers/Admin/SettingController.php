<?php
// controllers/Admin/SettingController.php

class SettingController extends Controller {

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            redirect('admin/login');
        }
    }

    /**
     * Display settings page
     */
    public function index() {
        $settings = get_settings();
        
        $this->render('admin/settings', [
            'pageTitle' => 'Website Settings',
            'settings' => $settings,
            'breadcrumbs' => ['System Management' => '#', 'Website Settings' => '']
        ]);
    }

    /**
     * Update settings details
     */
    public function update() {
        $this->validateMethod('POST');

        $website_name = $_POST['website_name'] ?? 'Admin Panel';
        $logo = $_POST['logo'] ?? '';
        $favicon = $_POST['favicon'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $footer_content = $_POST['footer_content'] ?? '';
        $copyright_text = $_POST['copyright_text'] ?? '';
        $facebook_url = $_POST['facebook_url'] ?? '';
        $instagram_url = $_POST['instagram_url'] ?? '';
        $linkedin_url = $_POST['linkedin_url'] ?? '';
        $youtube_url = $_POST['youtube_url'] ?? '';
        $google_analytics_code = $_POST['google_analytics_code'] ?? '';
        $meta_title = $_POST['meta_title'] ?? '';
        $meta_keywords = $_POST['meta_keywords'] ?? '';
        $meta_description = $_POST['meta_description'] ?? '';

        $db = Database::connect();
        
        // Ensure ID 1 exists
        $db->query("INSERT IGNORE INTO `settings` (`id`, `website_name`) VALUES (1, 'Admin Panel')");

        $stmt = $db->prepare("
            UPDATE `settings` 
            SET `website_name` = ?, `logo` = ?, `favicon` = ?, `email` = ?, `phone` = ?, `address` = ?, 
                `footer_content` = ?, `copyright_text` = ?, `facebook_url` = ?, `instagram_url` = ?, 
                `linkedin_url` = ?, `youtube_url` = ?, `google_analytics_code` = ?, 
                `meta_title` = ?, `meta_keywords` = ?, `meta_description` = ?
            WHERE `id` = 1
        ");
        
        $success = $stmt->execute([
            $website_name, $logo, $favicon, $email, $phone, $address,
            $footer_content, $copyright_text, $facebook_url, $instagram_url,
            $linkedin_url, $youtube_url, $google_analytics_code,
            $meta_title, $meta_keywords, $meta_description
        ]);

        if ($success) {
            log_activity('Updated website settings configurations', 'Settings');
            return $this->json('success', 'Website settings updated successfully.');
        }
        return $this->json('error', 'Failed to update website settings.');
    }
}
?>
