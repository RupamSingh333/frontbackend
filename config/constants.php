<?php
// config/constants.php

// Define directory paths
define('ROOT_DIR', str_replace('\\', '/', dirname(__DIR__)));
define('CONFIG_DIR', ROOT_DIR . '/config');
define('CONTROLLERS_DIR', ROOT_DIR . '/controllers');
define('MODELS_DIR', ROOT_DIR . '/models');
define('VIEWS_DIR', ROOT_DIR . '/views');
define('UPLOADS_DIR', ROOT_DIR . '/uploads');
define('HELPERS_DIR', ROOT_DIR . '/helpers');
define('MIDDLEWARE_DIR', ROOT_DIR . '/middleware');
define('FRONTEND_DIR', ROOT_DIR . '/frontend');

// Dynamic base URL detection
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || ($_SERVER['SERVER_PORT'] ?? 80) == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$script_name = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
$base_dir = str_replace('\\', '/', dirname($script_name));
if ($base_dir === '/') {
    $base_dir = '';
}
define('BASE_URL', $protocol . $host . $base_dir . '/');

// Upload base URL
define('UPLOAD_URL', BASE_URL . 'uploads/');

// Session settings
define('SESSION_TIMEOUT', 1800); // 30 minutes in seconds
?>
