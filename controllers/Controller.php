<?php
// controllers/Controller.php

class Controller {
    /**
     * Render the admin view with data
     */
    protected function render($viewPath, $data = [], $layout = 'admin') {
        view($viewPath, $data, $layout);
    }

    /**
     * Return JSON response wrapper
     */
    protected function json($status, $message, $extra = []) {
        json_response($status, $message, $extra);
    }

    /**
     * Helper to read JSON request body (for raw post/put APIs)
     */
    protected function getJsonBody() {
        $raw = file_get_contents('php://input');
        return json_decode($raw, true) ?: [];
    }

    /**
     * Assert if the request is POST
     */
    protected function validateMethod($method = 'POST') {
        if ($_SERVER['REQUEST_METHOD'] !== strtoupper($method)) {
            if (is_ajax()) {
                http_response_code(405);
                $this->json('error', 'Method not allowed.');
            }
            http_response_code(405);
            die("405 Method Not Allowed");
        }
    }
}
?>
