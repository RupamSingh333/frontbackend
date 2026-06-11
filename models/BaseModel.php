<?php
// models/BaseModel.php

class BaseModel {
    protected $db;
    protected $table;

    public function __construct() {
        $this->db = Database::connect();
    }

    /**
     * Get all records from table
     */
    public function all($order = 'id DESC') {
        $query = "SELECT * FROM `{$this->table}` ORDER BY {$order}";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll();
    }

    /**
     * Find a single record by primary key
     */
    public function find($id) {
        $query = "SELECT * FROM `{$this->table}` WHERE `id` = ? LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Delete a record by ID
     */
    public function delete($id) {
        $query = "DELETE FROM `{$this->table}` WHERE `id` = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }

    /**
     * Perform bulk delete
     */
    public function bulkDelete($ids) {
        if (empty($ids)) {
            return false;
        }
        
        // Ensure ids are sanitised
        $ids = array_map('intval', $ids);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        
        $query = "DELETE FROM `{$this->table}` WHERE `id` IN ({$placeholders})";
        $stmt = $this->db->prepare($query);
        return $stmt->execute($ids);
    }

    /**
     * Toggle the status field (active/inactive)
     */
    public function updateStatus($id, $status) {
        $query = "UPDATE `{$this->table}` SET `status` = ?, `updated_at` = CURRENT_TIMESTAMP WHERE `id` = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$status, $id]);
    }
    
    /**
     * Count total rows in this table
     */
    public function count($conditions = '', $params = []) {
        $query = "SELECT COUNT(*) FROM `{$this->table}`";
        if (!empty($conditions)) {
            $query .= " WHERE " . $conditions;
        }
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }
}
?>
