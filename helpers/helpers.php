<?php
// helpers/helpers.php

/**
 * Check if the request is an AJAX request
 */
function is_ajax() {
    return (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') || 
           (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false);
}

/**
 * Sanitize variables for XSS protection
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(trim($data ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect helper
 */
function redirect($url) {
    header("Location: " . BASE_URL . ltrim($url, '/'));
    exit;
}

/**
 * Return JSON response
 */
function json_response($status, $message, $extra = []) {
    header('Content-Type: application/json');
    echo json_encode(array_merge([
        'status' => $status,
        'message' => $message
    ], $extra));
    exit;
}

/**
 * Render a view with parameters
 */
function view($path, $data = [], $layout = 'admin') {
    extract($data);
    
    // Inject global website settings into views
    $settings = get_settings();
    
    if ($layout === 'admin') {
        require_once VIEWS_DIR . '/layouts/header.php';
        require_once VIEWS_DIR . '/' . $path . '.php';
        require_once VIEWS_DIR . '/layouts/footer.php';
    } else {
        // Bare output
        require_once VIEWS_DIR . '/' . $path . '.php';
    }
}

/**
 * Get dynamic website settings
 */
function get_settings() {
    static $settings = null;
    if ($settings === null) {
        try {
            $db = Database::connect();
            $stmt = $db->query("SELECT * FROM settings WHERE id = 1 LIMIT 1");
            $settings = $stmt->fetch() ?: [];
        } catch (Exception $e) {
            $settings = [];
        }
    }
    return $settings;
}

/**
 * Log activity to DB
 */
function log_activity($action, $module) {
    $userId = $_SESSION['user_id'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    
    try {
        $db = Database::connect();
        $stmt = $db->prepare("INSERT INTO activity_logs (user_id, action, module, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $action, $module, $ip]);
    } catch (Exception $e) {
        // Fallback silently if DB is locked
    }
}

/**
 * Get currently authenticated user details
 */
function auth() {
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'username' => $_SESSION['user_username'],
        'email' => $_SESSION['user_email'],
        'role_id' => $_SESSION['user_role_id'],
        'role_name' => $_SESSION['user_role_name']
    ];
}

/**
 * Check if logged in user has permission for a module/action
 */
function has_permission($module, $action) {
    if (!isset($_SESSION['user_id'])) {
        return false;
    }
    
    $userId = $_SESSION['user_id'];
    $roleId = $_SESSION['user_role_id'] ?? null;
    
    // Admin role (ID 1) bypasses all permission checks
    if ($roleId == 1) {
        return true;
    }
    
    static $userPermissions = null;
    if ($userPermissions === null) {
        try {
            $db = Database::connect();
            $stmt = $db->prepare("
                SELECT p.module, p.action 
                FROM user_permissions up
                JOIN permissions p ON up.permission_id = p.id
                WHERE up.user_id = ?
            ");
            $stmt->execute([$userId]);
            $userPermissions = [];
            while ($row = $stmt->fetch()) {
                $userPermissions[$row['module']][$row['action']] = true;
            }
        } catch (Exception $e) {
            $userPermissions = [];
        }
    }
    
    return isset($userPermissions[$module][$action]);
}

/**
 * Generate CSRF token input tag
 */
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . ($_SESSION['csrf_token'] ?? '') . '">';
}

/**
 * Retrieve old input field content
 */
function old($field, $default = '') {
    return $_POST[$field] ?? $default;
}

/**
 * Generate clean SEO friendly URL slug
 */
function slugify($text) {
    // replace non letter or digits by -
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    // transliterate
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    // remove unwanted characters
    $text = preg_replace('~[^-\w]+~', '', $text);
    // trim
    $text = trim($text, '-');
    // remove duplicate -
    $text = preg_replace('~-+~', '-', $text);
    // lowercase
    $text = strtolower($text);
    return empty($text) ? 'n-a' : $text;
}
?>
