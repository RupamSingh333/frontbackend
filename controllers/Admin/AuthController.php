<?php
// controllers/Admin/AuthController.php

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Display Login page & handle Login requests
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $remember = isset($_POST['remember']);

            if (empty($username) || empty($password)) {
                if (is_ajax()) {
                    return $this->json('error', 'Username/Email and Password are required.');
                }
                $_SESSION['error'] = 'Username/Email and Password are required.';
                return redirect('admin/login');
            }

            $user = $this->userModel->authenticate($username, $password);
            if ($user) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_username'] = $user['username'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role_id'] = $user['role_id'];
                $_SESSION['user_role_name'] = $user['role_name'];
                $_SESSION['last_activity'] = time();

                // Handle Remember Me Cookie
                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    $this->userModel->updateRememberToken($user['id'], $token);
                    // Cookie valid for 30 days
                    setcookie('remember_me', $token, time() + (86400 * 30), "/"); 
                }

                // Log Activity
                log_activity('Logged In successfully', 'Authentication');

                if (is_ajax()) {
                    return $this->json('success', 'Logged in successfully.', ['redirect' => BASE_URL . 'admin/dashboard']);
                }
                return redirect('admin/dashboard');
            } else {
                // Log failed activity
                log_activity("Failed login attempt for username: " . sanitize($username), 'Authentication');

                if (is_ajax()) {
                    return $this->json('error', 'Invalid login credentials or account inactive.');
                }
                $_SESSION['error'] = 'Invalid login credentials or account inactive.';
                return redirect('admin/login');
            }
        }

        // GET Request: render login page
        $this->render('admin/auth/login', ['pageTitle' => 'Admin Login'], 'admin_bare');
    }

    /**
     * Terminate session & logout
     */
    public function logout() {
        if (isset($_SESSION['user_id'])) {
            log_activity('Logged Out successfully', 'Authentication');
            $this->userModel->updateRememberToken($_SESSION['user_id'], null);
        }
        
        // Remove cookie
        setcookie('remember_me', '', time() - 3600, "/");

        // Clear session
        session_unset();
        session_destroy();

        if (is_ajax()) {
            return $this->json('success', 'Logged out successfully.', ['redirect' => BASE_URL . 'admin/login']);
        }
        return redirect('admin/login');
    }

    /**
     * Handle Password Forgot request
     */
    public function forgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            
            if (empty($email)) {
                return $this->json('error', 'Please provide your email address.');
            }

            // Look up email in users table
            $db = Database::connect();
            $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND status = 'active' LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user) {
                // Generate token
                $token = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

                // Save token in database
                $stmt = $db->prepare("UPDATE users SET reset_token = ?, reset_expires_at = ? WHERE id = ?");
                $stmt->execute([$token, $expires, $user['id']]);

                // Create link
                $resetUrl = BASE_URL . 'admin/reset-password?token=' . $token;

                // Log token in activity log for developer retrieval/testing
                log_activity("Forgot Password: Link generated for " . sanitize($email), 'Authentication');
                
                return $this->json('success', 'A reset link has been successfully logged. Please check activity logs.', [
                    'reset_link' => $resetUrl
                ]);
            }

            // Secure response delay/masking
            log_activity("Forgot Password request for unregistered email: " . sanitize($email), 'Authentication');
            return $this->json('success', 'If the email address exists in our system, a reset link has been generated.');
        }

        $this->render('admin/auth/forgot-password', ['pageTitle' => 'Forgot Password'], 'admin_bare');
    }

    /**
     * Reset password using token
     */
    public function resetPassword() {
        $token = $_GET['token'] ?? $_POST['token'] ?? '';
        
        if (empty($token)) {
            $_SESSION['error'] = 'Token missing.';
            return redirect('admin/login');
        }

        // Validate token expiry and database match
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM users WHERE reset_token = ? AND reset_expires_at > NOW() LIMIT 1");
        $stmt->execute([$token]);
        $user = $stmt->fetch();

        if (!$user) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                return $this->json('error', 'Token is invalid or has expired.');
            }
            $_SESSION['error'] = 'Password reset token has expired or is invalid.';
            return redirect('admin/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if (empty($password) || strlen($password) < 6) {
                return $this->json('error', 'Password must be at least 6 characters.');
            }

            if ($password !== $confirmPassword) {
                return $this->json('error', 'Passwords do not match.');
            }

            // Update in DB and clear tokens
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $db->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires_at = NULL WHERE id = ?");
            $stmt->execute([$hashed, $user['id']]);

            log_activity("Password reset completed for " . $user['username'], 'Authentication');

            return $this->json('success', 'Your password has been successfully updated. You may now login.', [
                'redirect' => BASE_URL . 'admin/login'
            ]);
        }

        $this->render('admin/auth/reset-password', ['pageTitle' => 'Reset Password', 'token' => $token], 'admin_bare');
    }

    /**
     * Update current logged in password
     */
    public function changePassword() {
        $this->validateMethod('POST');
        
        $oldPassword = $_POST['old_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($oldPassword) || empty($newPassword)) {
            return $this->json('error', 'All fields are required.');
        }

        if (strlen($newPassword) < 6) {
            return $this->json('error', 'New password must be at least 6 characters.');
        }

        if ($newPassword !== $confirmPassword) {
            return $this->json('error', 'Confirm password does not match.');
        }

        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();

        if (!password_verify($oldPassword, $user['password'])) {
            return $this->json('error', 'Incorrect current password.');
        }

        $hashed = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashed, $_SESSION['user_id']]);

        log_activity('Password updated inside profile settings', 'Authentication');

        return $this->json('success', 'Your password was successfully updated.');
    }
}
?>
