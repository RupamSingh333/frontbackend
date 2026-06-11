<?php
// controllers/Admin/DashboardController.php

class DashboardController extends Controller {

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            redirect('admin/login');
        }
    }

    /**
     * Dashboard view index
     */
    public function index() {
        $db = Database::connect();
        
        // Aggregate statistics counts
        try {
            $totalUsers = $db->query("SELECT COUNT(*) FROM `users`")->fetchColumn();
        } catch (Exception $e) { $totalUsers = 0; }
        
        try {
            $totalProducts = $db->query("SELECT COUNT(*) FROM `products`")->fetchColumn();
        } catch (Exception $e) { $totalProducts = 0; }
        
        try {
            $totalCategories = $db->query("SELECT COUNT(*) FROM `categories`")->fetchColumn();
        } catch (Exception $e) { $totalCategories = 0; }
        
        try {
            $totalBlogs = $db->query("SELECT COUNT(*) FROM `blogs`")->fetchColumn();
        } catch (Exception $e) { $totalBlogs = 0; }
        
        try {
            $totalEnquiries = $db->query("SELECT COUNT(*) FROM `contacts`")->fetchColumn();
        } catch (Exception $e) { $totalEnquiries = 0; }

        try {
            $totalBanners = $db->query("SELECT COUNT(*) FROM `banners`")->fetchColumn();
        } catch (Exception $e) { $totalBanners = 0; }

        try {
            $totalTestimonials = $db->query("SELECT COUNT(*) FROM `testimonials`")->fetchColumn();
        } catch (Exception $e) { $totalTestimonials = 0; }

        // Fetch recent 8 system actions
        try {
            $stmt = $db->query("
                SELECT l.*, u.username as user_name 
                FROM `activity_logs` l
                LEFT JOIN `users` u ON l.user_id = u.id
                ORDER BY l.id DESC
                LIMIT 8
            ");
            $recentActivities = $stmt->fetchAll() ?: [];
        } catch (Exception $e) { $recentActivities = []; }

        // Fetch recent 5 logins / authentication logs
        try {
            $stmt = $db->query("
                SELECT l.*, u.username as user_name 
                FROM `activity_logs` l
                LEFT JOIN `users` u ON l.user_id = u.id
                WHERE l.action LIKE '%Logged In%' OR l.action LIKE '%Logout%' OR l.action LIKE '%Timeout%'
                ORDER BY l.id DESC
                LIMIT 5
            ");
            $recentLogins = $stmt->fetchAll() ?: [];
        } catch (Exception $e) { $recentLogins = []; }

        $this->render('admin/dashboard', [
            'pageTitle' => 'Dashboard',
            'stats' => [
                'users' => $totalUsers,
                'products' => $totalProducts,
                'categories' => $totalCategories,
                'blogs' => $totalBlogs,
                'enquiries' => $totalEnquiries,
                'banners' => $totalBanners,
                'testimonials' => $totalTestimonials
            ],
            'recentActivities' => $recentActivities,
            'recentLogins' => $recentLogins
        ]);
    }

    /**
     * Render the system activity logs view page
     */
    public function activityLogs() {
        $db = Database::connect();
        
        try {
            $stmt = $db->query("
                SELECT l.*, u.username as user_name, u.name as name
                FROM `activity_logs` l
                LEFT JOIN `users` u ON l.user_id = u.id
                ORDER BY l.id DESC
            ");
            $logs = $stmt->fetchAll() ?: [];
        } catch (Exception $e) {
            $logs = [];
        }

        $this->render('admin/activity_logs', [
            'pageTitle' => 'Activity Logs',
            'logs' => $logs,
            'breadcrumbs' => ['System Management' => '#', 'Activity Logs' => '']
        ]);
    }
}
?>
