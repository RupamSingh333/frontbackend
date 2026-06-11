<?php
// controllers/Admin/MenuController.php

class MenuController extends Controller {

    /**
     * List and sort menus
     */
    public function index() {
        $db = Database::connect();
        
        // Fetch root level parent menus
        $stmt = $db->query("SELECT * FROM `menus` WHERE `parent_id` IS NULL ORDER BY `sort_order` ASC");
        $parents = $stmt->fetchAll();
        
        $menus = [];
        foreach ($parents as $parent) {
            // Fetch children for each parent
            $childStmt = $db->prepare("SELECT * FROM `menus` WHERE `parent_id` = ? ORDER BY `sort_order` ASC");
            $childStmt->execute([$parent['id']]);
            $parent['children'] = $childStmt->fetchAll();
            $menus[] = $parent;
        }

        $this->render('admin/menus/index', [
            'pageTitle' => 'Menu Manager',
            'menus' => $menus,
            'breadcrumbs' => ['System Management' => '#', 'Menu Manager' => '']
        ]);
    }

    /**
     * Show create menu form
     */
    public function create() {
        $db = Database::connect();
        // Fetch eligible parent menus (menus that do not have a parent itself - 1 level submenu limit)
        $parents = $db->query("SELECT * FROM `menus` WHERE `parent_id` IS NULL AND `menu_url` = '#' ORDER BY `sort_order` ASC")->fetchAll();
        
        $this->render('admin/menus/create', [
            'pageTitle' => 'Add Menu Link',
            'parents' => $parents,
            'breadcrumbs' => ['System Management' => '#', 'Menu Manager' => 'admin/menus', 'Add Menu Link' => '']
        ]);
    }

    /**
     * Save new menu
     */
    public function store() {
        $this->validateMethod('POST');

        $menu_name = $_POST['menu_name'] ?? '';
        $menu_icon = $_POST['menu_icon'] ?? 'fas fa-link';
        $menu_url = $_POST['menu_url'] ?? '';
        $parent_id = $_POST['parent_id'] !== '' ? intval($_POST['parent_id']) : null;
        $status = $_POST['status'] ?? 'active';

        if (empty($menu_name) || empty($menu_url)) {
            return $this->json('error', 'Menu Name and Menu URL are required.');
        }

        $db = Database::connect();
        
        // Auto calculate sort order (append to end)
        if ($parent_id) {
            $stmt = $db->prepare("SELECT MAX(sort_order) FROM menus WHERE parent_id = ?");
            $stmt->execute([$parent_id]);
        } else {
            $stmt = $db->query("SELECT MAX(sort_order) FROM menus WHERE parent_id IS NULL");
        }
        $maxOrder = intval($stmt->fetchColumn()) + 1;

        $stmt = $db->prepare("
            INSERT INTO menus (menu_name, menu_icon, menu_url, parent_id, sort_order, status)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $success = $stmt->execute([$menu_name, $menu_icon, $menu_url, $parent_id, $maxOrder, $status]);

        if ($success) {
            log_activity("Created menu item: {$menu_name}", 'Menu Manager');
            return $this->json('success', 'Menu link added successfully.', ['redirect' => BASE_URL . 'admin/menus']);
        }

        return $this->json('error', 'Failed to add menu link.');
    }

    /**
     * Show edit form
     */
    public function edit() {
        $id = intval($_GET['id'] ?? 0);
        $db = Database::connect();
        
        $stmt = $db->prepare("SELECT * FROM menus WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $menu = $stmt->fetch();

        if (!$menu) {
            redirect('admin/menus');
        }

        // Fetch eligible parent menus (excluding self)
        $stmt = $db->prepare("SELECT * FROM `menus` WHERE `parent_id` IS NULL AND `menu_url` = '#' AND `id` != ? ORDER BY `sort_order` ASC");
        $stmt->execute([$id]);
        $parents = $stmt->fetchAll();

        $this->render('admin/menus/edit', [
            'pageTitle' => 'Edit Menu Link',
            'menu' => $menu,
            'parents' => $parents,
            'breadcrumbs' => ['System Management' => '#', 'Menu Manager' => 'admin/menus', 'Edit Menu Link' => '']
        ]);
    }

    /**
     * Update menu link details
     */
    public function update() {
        $this->validateMethod('POST');

        $id = intval($_POST['id'] ?? 0);
        $menu_name = $_POST['menu_name'] ?? '';
        $menu_icon = $_POST['menu_icon'] ?? 'fas fa-link';
        $menu_url = $_POST['menu_url'] ?? '';
        $parent_id = $_POST['parent_id'] !== '' ? intval($_POST['parent_id']) : null;
        $status = $_POST['status'] ?? 'active';

        if (empty($menu_name) || empty($menu_url)) {
            return $this->json('error', 'Menu Name and Menu URL are required.');
        }

        // Prevent setting parent_id to itself
        if ($parent_id !== null && $parent_id === $id) {
            return $this->json('error', 'A menu link cannot be its own parent.');
        }

        $db = Database::connect();
        
        $stmt = $db->prepare("
            UPDATE menus 
            SET menu_name = ?, menu_icon = ?, menu_url = ?, parent_id = ?, status = ?
            WHERE id = ?
        ");
        $success = $stmt->execute([$menu_name, $menu_icon, $menu_url, $parent_id, $status, $id]);

        if ($success) {
            log_activity("Updated menu item: {$menu_name}", 'Menu Manager');
            return $this->json('success', 'Menu link updated successfully.', ['redirect' => BASE_URL . 'admin/menus']);
        }

        return $this->json('error', 'Failed to update menu link.');
    }

    /**
     * Delete menu link
     */
    public function delete() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);

        $db = Database::connect();
        // Check if menu has children
        $stmt = $db->prepare("SELECT COUNT(*) FROM menus WHERE parent_id = ?");
        $stmt->execute([$id]);
        if ($stmt->fetchColumn() > 0) {
            return $this->json('error', 'Cannot delete a parent menu that has submenus. Please delete or re-assign submenus first.');
        }

        // Fetch name for log
        $stmt = $db->prepare("SELECT menu_name FROM menus WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $name = $stmt->fetchColumn();

        $stmt = $db->prepare("DELETE FROM menus WHERE id = ?");
        if ($stmt->execute([$id])) {
            log_activity("Deleted menu item: {$name}", 'Menu Manager');
            return $this->json('success', 'Menu link deleted successfully.');
        }

        return $this->json('error', 'Failed to delete menu link.');
    }

    /**
     * Toggle status active/inactive
     */
    public function toggleStatus() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        $db = Database::connect();
        $stmt = $db->prepare("UPDATE menus SET status = ? WHERE id = ?");
        if ($stmt->execute([$status, $id])) {
            $stmt = $db->prepare("SELECT menu_name FROM menus WHERE id = ? LIMIT 1");
            $stmt->execute([$id]);
            $name = $stmt->fetchColumn();
            
            log_activity("Toggled status of menu link {$name} to {$status}", 'Menu Manager');
            return $this->json('success', "Menu link is now {$status}.");
        }

        return $this->json('error', 'Failed to update menu status.');
    }

    /**
     * Sort menu list via drag-and-drop AJAX
     */
    public function sort() {
        $this->validateMethod('POST');
        $order = $_POST['order'] ?? [];

        if (empty($order)) {
            return $this->json('error', 'No order list supplied.');
        }

        $db = Database::connect();
        try {
            $db->beginTransaction();
            $stmt = $db->prepare("UPDATE menus SET sort_order = ? WHERE id = ?");
            foreach ($order as $sortIndex => $id) {
                $stmt->execute([$sortIndex + 1, intval($id)]);
            }
            $db->commit();
            log_activity('Re-sorted sidebar menu order', 'Menu Manager');
            return $this->json('success', 'Menu order saved successfully.');
        } catch (Exception $e) {
            $db->rollBack();
            return $this->json('error', 'Failed to save order: ' . $e->getMessage());
        }
    }
}
?>
