<?php
// controllers/Admin/ContactController.php

class ContactController extends Controller {

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            redirect('admin/login');
        }
    }

    /**
     * List enquiries
     */
    public function index() {
        $db = Database::connect();
        $contacts = $db->query("SELECT * FROM `contacts` ORDER BY `id` DESC")->fetchAll();
        
        $this->render('admin/contacts/index', [
            'pageTitle' => 'Enquiries Log',
            'contacts' => $contacts,
            'breadcrumbs' => ['Enquiries' => '']
        ]);
    }

    /**
     * Delete an enquiry
     */
    public function delete() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);

        $db = Database::connect();
        $stmt = $db->prepare("SELECT `name`, `subject` FROM `contacts` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $contact = $stmt->fetch();

        if ($contact) {
            $stmt = $db->prepare("DELETE FROM `contacts` WHERE `id` = ?");
            if ($stmt->execute([$id])) {
                log_activity("Deleted enquiry from {$contact['name']}: {$contact['subject']}", 'Contacts');
                return $this->json('success', 'Enquiry deleted successfully.');
            }
        }
        return $this->json('error', 'Failed to delete enquiry.');
    }

    /**
     * Bulk Delete enquiries
     */
    public function bulkDelete() {
        $this->validateMethod('POST');
        $ids = $_POST['ids'] ?? [];

        if (empty($ids)) {
            return $this->json('error', 'No entries selected.');
        }

        $ids = array_map('intval', $ids);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        
        $db = Database::connect();
        $stmt = $db->prepare("DELETE FROM `contacts` WHERE `id` IN ($placeholders)");
        if ($stmt->execute($ids)) {
            log_activity("Bulk deleted enquiries. Count: " . count($ids), 'Contacts');
            return $this->json('success', 'Selected enquiries deleted successfully.');
        }
        return $this->json('error', 'Failed to delete selected entries.');
    }
}
?>
