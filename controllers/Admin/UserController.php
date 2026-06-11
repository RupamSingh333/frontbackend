<?php
// controllers/Admin/UserController.php

class UserController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * List Users
     */
    public function index() {
        $db = Database::connect();
        $stmt = $db->query("
            SELECT u.*, r.name as role_name 
            FROM `users` u
            JOIN `roles` r ON u.role_id = r.id 
            ORDER BY u.id DESC
        ");
        $users = $stmt->fetchAll();

        $this->render('admin/users/index', [
            'pageTitle' => 'User Manager',
            'users' => $users,
            'breadcrumbs' => ['System Management' => '#', 'User Manager' => '']
        ]);
    }

    /**
     * Show User Create Form
     */
    public function create() {
        $roles = $this->userModel->getRoles();
        $this->render('admin/users/create', [
            'pageTitle' => 'Add New User',
            'roles' => $roles,
            'breadcrumbs' => ['System Management' => '#', 'User Manager' => 'admin/users', 'Add New User' => '']
        ]);
    }

    /**
     * Save New User
     */
    public function store() {
        $this->validateMethod('POST');

        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $mobile = $_POST['mobile'] ?? null;
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $role_id = intval($_POST['role_id'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        if (empty($name) || empty($email) || empty($username) || empty($password) || empty($role_id)) {
            return $this->json('error', 'All required fields must be filled.');
        }

        if (strlen($password) < 6) {
            return $this->json('error', 'Password must be at least 6 characters.');
        }

        $db = Database::connect();
        
        // Check unique username
        $stmt = $db->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            return $this->json('error', 'Username is already taken.');
        }

        // Check unique email
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return $this->json('error', 'Email is already registered.');
        }

        // Hash and insert
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $db->prepare("
            INSERT INTO users (name, email, mobile, username, password, role_id, status)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $success = $stmt->execute([$name, $email, $mobile, $username, $hashed, $role_id, $status]);

        if ($success) {
            log_activity("Created user: {$username}", 'User Manager');
            return $this->json('success', 'User created successfully.', ['redirect' => BASE_URL . 'admin/users']);
        }

        return $this->json('error', 'Failed to create user.');
    }

    /**
     * Show User Edit Form
     */
    public function edit() {
        $id = intval($_GET['id'] ?? 0);
        $user = $this->userModel->find($id);
        
        if (!$user) {
            redirect('admin/users');
        }

        $roles = $this->userModel->getRoles();
        $this->render('admin/users/edit', [
            'pageTitle' => 'Edit User',
            'user' => $user,
            'roles' => $roles,
            'breadcrumbs' => ['System Management' => '#', 'User Manager' => 'admin/users', 'Edit User' => '']
        ]);
    }

    /**
     * Update User Info
     */
    public function update() {
        $this->validateMethod('POST');

        $id = intval($_POST['id'] ?? 0);
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $mobile = $_POST['mobile'] ?? null;
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $role_id = intval($_POST['role_id'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->json('error', 'User not found.');
        }

        if (empty($name) || empty($email) || empty($username) || empty($role_id)) {
            return $this->json('error', 'All required fields must be filled.');
        }

        $db = Database::connect();
        
        // Check unique username
        $stmt = $db->prepare("SELECT id FROM users WHERE username = ? AND id != ? LIMIT 1");
        $stmt->execute([$username, $id]);
        if ($stmt->fetch()) {
            return $this->json('error', 'Username is already taken.');
        }

        // Check unique email
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1");
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            return $this->json('error', 'Email is already registered.');
        }

        // Prevent admin from deactivating themselves or changing their own role to non-admin
        if ($id === intval($_SESSION['user_id'])) {
            if ($status !== 'active') {
                return $this->json('error', 'You cannot deactivate your own account.');
            }
            if ($role_id !== intval($user['role_id'])) {
                return $this->json('error', 'You cannot change your own role.');
            }
        }

        // Build query
        if (!empty($password)) {
            if (strlen($password) < 6) {
                return $this->json('error', 'Password must be at least 6 characters.');
            }
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $db->prepare("
                UPDATE users 
                SET name = ?, email = ?, mobile = ?, username = ?, password = ?, role_id = ?, status = ?
                WHERE id = ?
            ");
            $success = $stmt->execute([$name, $email, $mobile, $username, $hashed, $role_id, $status, $id]);
        } else {
            $stmt = $db->prepare("
                UPDATE users 
                SET name = ?, email = ?, mobile = ?, username = ?, role_id = ?, status = ?
                WHERE id = ?
            ");
            $success = $stmt->execute([$name, $email, $mobile, $username, $role_id, $status, $id]);
        }

        if ($success) {
            log_activity("Updated user info: {$username}", 'User Manager');
            return $this->json('success', 'User details updated successfully.', ['redirect' => BASE_URL . 'admin/users']);
        }

        return $this->json('error', 'Failed to update user.');
    }

    /**
     * Delete User
     */
    public function delete() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);

        if ($id === intval($_SESSION['user_id'])) {
            return $this->json('error', 'You cannot delete your own logged-in account.');
        }

        $user = $this->userModel->find($id);
        if ($user && $this->userModel->delete($id)) {
            log_activity("Deleted user: {$user['username']}", 'User Manager');
            return $this->json('success', 'User deleted successfully.');
        }

        return $this->json('error', 'Failed to delete user.');
    }

    /**
     * Toggle User Status
     */
    public function toggleStatus() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        if ($id === intval($_SESSION['user_id'])) {
            return $this->json('error', 'You cannot change your own status.');
        }

        if ($this->userModel->updateStatus($id, $status)) {
            $user = $this->userModel->find($id);
            log_activity("Toggled status of user {$user['username']} to {$status}", 'User Manager');
            return $this->json('success', "User account is now {$status}.");
        }

        return $this->json('error', 'Failed to update user status.');
    }

    /**
     * Bulk Delete Users
     */
    public function bulkDelete() {
        $this->validateMethod('POST');
        $ids = $_POST['ids'] ?? [];

        if (empty($ids)) {
            return $this->json('error', 'No users selected.');
        }

        // Filter out own ID
        $myId = intval($_SESSION['user_id']);
        $filteredIds = array_filter($ids, function($val) use ($myId) {
            return intval($val) !== $myId;
        });

        if (empty($filteredIds)) {
            return $this->json('error', 'You cannot delete your own logged-in account.');
        }

        if ($this->userModel->bulkDelete($filteredIds)) {
            log_activity("Bulk deleted users count: " . count($filteredIds), 'User Manager');
            return $this->json('success', 'Selected user accounts deleted successfully.');
        }

        return $this->json('error', 'Failed to delete users.');
    }

    /**
     * Display user permission matrix editor
     */
    public function permissions() {
        $db = Database::connect();
        
        // Fetch all users who are not administrators
        $users = $db->query("
            SELECT u.*, r.name as role_name 
            FROM users u 
            JOIN roles r ON u.role_id = r.id 
            WHERE u.role_id != 1 
            ORDER BY u.name ASC
        ")->fetchAll();
        
        // Selected user (defaults to the first user in list, or GET parameter)
        $userId = intval($_GET['user_id'] ?? 0);
        if ($userId <= 0 && !empty($users)) {
            $userId = $users[0]['id'];
        }
        
        // Fetch all permissions grouped by module
        $permsStmt = $db->query("SELECT * FROM permissions ORDER BY module ASC, id ASC");
        $allPermissions = [];
        while ($row = $permsStmt->fetch()) {
            $allPermissions[$row['module']][] = $row;
        }

        // Fetch permissions currently held by this user
        $activePermIds = [];
        if ($userId > 0) {
            $userPermStmt = $db->prepare("SELECT permission_id FROM user_permissions WHERE user_id = ?");
            $userPermStmt->execute([$userId]);
            $activePermIds = $userPermStmt->fetchAll(PDO::FETCH_COLUMN);
        }

        $this->render('admin/users/permissions', [
            'pageTitle' => 'User-Based Permission Matrix',
            'users' => $users,
            'selectedUserId' => $userId,
            'allPermissions' => $allPermissions,
            'activePermIds' => $activePermIds,
            'breadcrumbs' => ['System Management' => '#', 'User Manager' => 'admin/users', 'Permissions' => '']
        ]);
    }

    /**
     * Save User-Permissions matrix
     */
    public function savePermissions() {
        $this->validateMethod('POST');

        $userId = intval($_POST['user_id'] ?? 0);
        $permissions = $_POST['permissions'] ?? [];

        if ($userId <= 0) {
            return $this->json('error', 'Invalid User ID.');
        }

        $db = Database::connect();
        
        // Assert user is not admin
        $stmt = $db->prepare("SELECT role_id, username FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        if (!$user) {
            return $this->json('error', 'User not found.');
        }
        if (intval($user['role_id']) === 1) {
            return $this->json('error', 'System Administrator permissions cannot be modified.');
        }

        try {
            $db->beginTransaction();
            
            // 1. Wipe current user permissions
            $stmt = $db->prepare("DELETE FROM user_permissions WHERE user_id = ?");
            $stmt->execute([$userId]);
            
            // 2. Insert new selections
            if (!empty($permissions)) {
                $stmt = $db->prepare("INSERT INTO user_permissions (user_id, permission_id) VALUES (?, ?)");
                foreach ($permissions as $permId) {
                    $stmt->execute([$userId, intval($permId)]);
                }
            }
            
            log_activity("Updated permissions matrix for user: {$user['username']}", 'User Manager');
            
            $db->commit();
            return $this->json('success', "Permissions for user '{$user['username']}' successfully updated.");
        } catch (Exception $e) {
            $db->rollBack();
            return $this->json('error', 'Database operation failed: ' . $e->getMessage());
        }
    }
}
?>
