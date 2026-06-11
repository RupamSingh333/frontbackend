<?php
// middleware/AuthMiddleware.php

class AuthMiddleware {
    /**
     * Intercept and validate request authorization
     */
    public static function handle($route) {
        $publicRoutes = [
            'admin/login',
            'admin/forgot-password',
            'admin/reset-password'
        ];

        // 1. If it's a public login/auth route
        if (in_array($route, $publicRoutes)) {
            if (isset($_SESSION['user_id'])) {
                redirect('admin/dashboard');
            }
            return;
        }

        // 2. User must be logged in for all other admin routes
        if (!isset($_SESSION['user_id'])) {
            if (is_ajax()) {
                http_response_code(401);
                json_response('error', 'Session timed out. Please refresh and login again.');
            }
            redirect('admin/login');
        }

        // 3. Logout, Dashboard, and Password Change don't require module checks
        if ($route === 'admin/logout' || $route === 'admin/change-password' || $route === 'admin/dashboard') {
            return;
        }

        // 4. Check dynamic permission mapping
        $resolved = self::resolvePermission($route);
        if ($resolved) {
            list($module, $action) = $resolved;
            if (!has_permission($module, $action)) {
                if (is_ajax()) {
                    http_response_code(403);
                    json_response('error', 'Access denied. You do not have permission to execute this operation.');
                }
                
                // Load 403 View
                http_response_code(403);
                $settings = get_settings();
                $pageTitle = "403 Access Denied";
                
                // Render view using layout layout
                view('admin/auth/403', ['pageTitle' => $pageTitle], 'admin_bare');
                exit;
            }
        }
    }

    /**
     * Map request path segments to module identifiers and permission actions
     */
    private static function resolvePermission($route) {
        $parts = explode('/', $route);
        if (($parts[0] ?? '') !== 'admin') {
            return null;
        }
        
        $module = $parts[1] ?? 'dashboard';
        $action = 'view'; // Default action is view
        
        if (isset($parts[2])) {
            $sub = $parts[2];
            if (in_array($sub, ['create', 'store', 'add'])) {
                $action = 'add';
            } elseif (in_array($sub, ['edit', 'update', 'status', 'toggle-status', 'save-permissions', 'permissions', 'sort'])) {
                $action = 'edit';
            } elseif (in_array($sub, ['delete', 'bulk-delete'])) {
                $action = 'delete';
            }
        }
        
        // Normalize route slugs to module names (databases)
        if ($module === 'team-members') {
            $module = 'team_members';
        } elseif ($module === 'activity-logs') {
            $module = 'activity_logs';
        }
        
        return [$module, $action];
    }
}
?>
