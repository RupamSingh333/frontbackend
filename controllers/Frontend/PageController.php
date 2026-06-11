<?php
// controllers/Frontend/PageController.php

class PageController extends Controller {

    /**
     * Handle public frontend contact enquiry submissions
     */
    public function submitContact() {
        $this->validateMethod('POST');

        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $mobile = $_POST['mobile'] ?? null;
        $subject = $_POST['subject'] ?? '';
        $message = $_POST['message'] ?? '';

        if (empty($name) || empty($email) || empty($message)) {
            return $this->json('error', 'Name, Email, and Message are required.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->json('error', 'Please enter a valid email address.');
        }

        try {
            $db = Database::connect();
            $stmt = $db->prepare("
                INSERT INTO `contacts` (`name`, `email`, `mobile`, `subject`, `message`)
                VALUES (?, ?, ?, ?, ?)
            ");
            $success = $stmt->execute([$name, $email, $mobile, $subject, $message]);

            if ($success) {
                // Log activity
                log_activity("New frontend enquiry submitted by {$name} ({$email})", 'Contacts');
                return $this->json('success', 'Your message has been sent successfully. We will get back to you soon.');
            }
        } catch (Exception $e) {
            return $this->json('error', 'Database write error: ' . $e->getMessage());
        }

        return $this->json('error', 'Failed to save enquiry. Please try again.');
    }
}
?>
