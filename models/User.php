<?php
// models/User.php

class User extends BaseModel {
    protected $table = 'users';

    public function __construct() {
        parent::__construct();
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM `users` LIKE 'reset_token'");
            if (!$stmt->fetch()) {
                $this->db->exec("ALTER TABLE `users` ADD COLUMN `reset_token` VARCHAR(100) DEFAULT NULL, ADD COLUMN `reset_expires_at` DATETIME DEFAULT NULL");
            }
        } catch (Exception $e) {}
    }

    /**
     * Find user by username or email
     */
    public function findByUsernameOrEmail($username) {
        $stmt = $this->db->prepare("
            SELECT u.*, r.name as role_name 
            FROM `users` u
            JOIN `roles` r ON u.role_id = r.id
            WHERE u.username = ? OR u.email = ? 
            LIMIT 1
        ");
        $stmt->execute([$username, $username]);
        return $stmt->fetch();
    }

    /**
     * Authenticate user credentials
     */
    public function authenticate($username, $password) {
        $user = $this->findByUsernameOrEmail($username);
        if ($user && $user['status'] === 'active') {
            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }
        return false;
    }

    /**
     * Update remember token for a user
     */
    public function updateRememberToken($id, $token) {
        $stmt = $this->db->prepare("UPDATE `users` SET `remember_token` = ? WHERE `id` = ?");
        return $stmt->execute([$token, $id]);
    }

    /**
     * Find user by remember token
     */
    public function findByRememberToken($token) {
        $stmt = $this->db->prepare("
            SELECT u.*, r.name as role_name 
            FROM `users` u
            JOIN `roles` r ON u.role_id = r.id
            WHERE u.remember_token = ? AND u.status = 'active' 
            LIMIT 1
        ");
        $stmt->execute([$token]);
        return $stmt->fetch();
    }

    /**
     * Update user password
     */
    public function updatePassword($id, $newPassword) {
        $hashed = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("UPDATE `users` SET `password` = ? WHERE `id` = ?");
        return $stmt->execute([$hashed, $id]);
    }

    /**
     * Retrieve all active roles
     */
    public function getRoles() {
        return $this->db->query("SELECT * FROM roles ORDER BY id ASC")->fetchAll();
    }
}
?>
