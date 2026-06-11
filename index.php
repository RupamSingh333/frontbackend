<?php
// index.php

// 1. Start session
session_start();

// 2. Load constants and database configurations
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/database.php';

// 3. Setup PSR-4 style autoloader
spl_autoload_register(function ($class) {
    // Convert namespace backslashes to forward slashes
    $classPath = str_replace('\\', '/', $class);
    
    $searchPaths = [
        ROOT_DIR . '/controllers/' . $classPath . '.php',
        ROOT_DIR . '/models/' . $classPath . '.php',
        ROOT_DIR . '/middleware/' . $classPath . '.php',
        ROOT_DIR . '/' . $classPath . '.php'
    ];
    
    foreach ($searchPaths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// 4. Load helper functions
require_once HELPERS_DIR . '/helpers.php';

// 5. Check for Remember Me cookie if user is not logged in
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
    try {
        $token = $_COOKIE['remember_me'];
        $db = Database::connect();
        $stmt = $db->prepare("
            SELECT u.*, r.name as role_name 
            FROM `users` u
            JOIN `roles` r ON u.role_id = r.id
            WHERE u.remember_token = ? AND u.status = 'active' 
            LIMIT 1
        ");
        $stmt->execute([$token]);
        $user = $stmt->fetch();
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_username'] = $user['username'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role_id'] = $user['role_id'];
            $_SESSION['user_role_name'] = $user['role_name'];
            $_SESSION['last_activity'] = time();
        }
    } catch (Exception $e) {}
}

// 6. Check Session Timeout
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        $userId = $_SESSION['user_id'];
        
        // Log timeout activity
        try {
            $db = Database::connect();
            $stmt = $db->prepare("INSERT INTO activity_logs (user_id, action, module, ip_address) VALUES (?, 'Session Timeout', 'Authentication', ?)");
            $stmt->execute([$userId, $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1']);
        } catch (Exception $e) {}
        
        // Destroy session
        session_unset();
        session_destroy();
        
        if (is_ajax()) {
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => 'Session timed out. Please login again.']);
            exit;
        }
        header("Location: " . BASE_URL . "admin/login?timeout=1");
        exit;
    }
    $_SESSION['last_activity'] = time();
}

// 6. CSRF Token Generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// 7. CSRF Protection for POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (empty($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        if (is_ajax()) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'CSRF security token mismatch.']);
            exit;
        }
        http_response_code(403);
        die("CSRF validation failed. Make sure your browser has cookies enabled.");
    }
}

// 8. Routing Dispatcher
$route = $_GET['route'] ?? '';
$route = trim($route, '/');

// If route is empty, load frontend home
if ($route === '') {
    $route = 'home';
}

$routes = require CONFIG_DIR . '/routes.php';

if (array_key_exists($route, $routes)) {
    // It's a matched MVC route
    $target = $routes[$route];
    list($controllerName, $methodName) = explode('@', $target);
    
    // Process middleware for admin route access control
    if (strpos($route, 'admin') === 0) {
        AuthMiddleware::handle($route);
    }
    
    // Instantiate and execute the controller action
    $controllerClass = $controllerName;
    if (!class_exists($controllerClass)) {
        $parts = explode('\\', $controllerClass);
        $className = end($parts);
        if (class_exists($className)) {
            $controllerClass = $className;
        }
    }
    
    if (class_exists($controllerClass)) {
        $controller = new $controllerClass();
        if (method_exists($controller, $methodName)) {
            $controller->$methodName();
            exit;
        }
    }
    
    // Method or class not found error
    http_response_code(500);
    die("Route points to non-existent action: " . $controllerClass . '@' . $methodName);
}

// If no matching route in routes.php, check physical file in frontend/ directory
// E.g., about-us -> frontend/about-us.php
$frontendFile = FRONTEND_DIR . '/' . $route . '.php';
if (file_exists($frontendFile)) {
    // If attempting to access home or other frontend pages, wrap it in frontend layout
    // Pass page variables and load settings
    $settings = get_settings();
    $pageTitle = ucwords(str_replace('-', ' ', $route));
    
    // Render the file
    require_once $frontendFile;
    exit;
}

// If no physical file, check database pages table for dynamic SEO-friendly slugs
try {
    $db = Database::connect();
    $stmt = $db->prepare("SELECT * FROM pages WHERE slug = ? AND status = 'active' LIMIT 1");
    $stmt->execute([$route]);
    $dynamicPage = $stmt->fetch();
    
    if ($dynamicPage) {
        $settings = get_settings();
        $pageTitle = $dynamicPage['title'];
        $metaTitle = $dynamicPage['meta_title'] ?: $dynamicPage['title'];
        $metaKeywords = $dynamicPage['meta_keywords'];
        $metaDescription = $dynamicPage['meta_description'];
        
        // Render via dynamic layout
        require_once VIEWS_DIR . '/frontend/page.php';
        exit;
    }
} catch (PDOException $e) {
    // Silent database failure or fallback
}

// Fallback: 404 Not Found page
http_response_code(404);
$settings = get_settings();
$pageTitle = "Page Not Found";
if (file_exists(FRONTEND_DIR . '/404.php')) {
    require_once FRONTEND_DIR . '/404.php';
} else {
    // Default styled 404 view
    echo "<h1>404 Not Found</h1><p>The page you are looking for does not exist.</p>";
}
exit;
?>
