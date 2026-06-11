<?php
// controllers/Admin/TeamController.php

class TeamController extends Controller {

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            redirect('admin/login');
        }
    }

    public function index() {
        $db = Database::connect();
        $members = $db->query("SELECT * FROM `team_members` ORDER BY `id` DESC")->fetchAll();
        
        $this->render('admin/team/index', [
            'pageTitle' => 'Team Members',
            'members' => $members,
            'breadcrumbs' => ['Team Members' => '']
        ]);
    }

    public function create() {
        $this->render('admin/team/create', [
            'pageTitle' => 'Add Team Member',
            'breadcrumbs' => ['Team Members' => 'admin/team-members', 'Add Member' => '']
        ]);
    }

    public function store() {
        $this->validateMethod('POST');

        $name = $_POST['name'] ?? '';
        $designation = $_POST['designation'] ?? '';
        $profile_image = $_POST['profile_image'] ?? '';
        $bio = $_POST['bio'] ?? '';
        $facebook_url = $_POST['facebook_url'] ?? '';
        $linkedin_url = $_POST['linkedin_url'] ?? '';
        $instagram_url = $_POST['instagram_url'] ?? '';
        $status = $_POST['status'] ?? 'active';

        if (empty($name) || empty($profile_image)) {
            return $this->json('error', 'Name and Profile Image are required.');
        }

        $db = Database::connect();
        $stmt = $db->prepare("
            INSERT INTO `team_members` (`name`, `designation`, `profile_image`, `bio`, `facebook_url`, `linkedin_url`, `instagram_url`, `status`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $success = $stmt->execute([$name, $designation, $profile_image, $bio, $facebook_url, $linkedin_url, $instagram_url, $status]);

        if ($success) {
            log_activity("Added team member: {$name}", 'Team Members');
            return $this->json('success', 'Team member added successfully.', ['redirect' => BASE_URL . 'admin/team-members']);
        }
        return $this->json('error', 'Failed to add team member.');
    }

    public function edit() {
        $id = intval($_GET['id'] ?? 0);
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM `team_members` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $member = $stmt->fetch();

        if (!$member) {
            redirect('admin/team-members');
        }

        $this->render('admin/team/edit', [
            'pageTitle' => 'Edit Team Member',
            'member' => $member,
            'breadcrumbs' => ['Team Members' => 'admin/team-members', 'Edit Member' => '']
        ]);
    }

    public function update() {
        $this->validateMethod('POST');

        $id = intval($_POST['id'] ?? 0);
        $name = $_POST['name'] ?? '';
        $designation = $_POST['designation'] ?? '';
        $profile_image = $_POST['profile_image'] ?? '';
        $bio = $_POST['bio'] ?? '';
        $facebook_url = $_POST['facebook_url'] ?? '';
        $linkedin_url = $_POST['linkedin_url'] ?? '';
        $instagram_url = $_POST['instagram_url'] ?? '';
        $status = $_POST['status'] ?? 'active';

        if (empty($name) || empty($profile_image)) {
            return $this->json('error', 'Name and Profile Image are required.');
        }

        $db = Database::connect();
        $stmt = $db->prepare("
            UPDATE `team_members` 
            SET `name` = ?, `designation` = ?, `profile_image` = ?, `bio` = ?, `facebook_url` = ?, `linkedin_url` = ?, `instagram_url` = ?, `status` = ?
            WHERE `id` = ?
        ");
        $success = $stmt->execute([$name, $designation, $profile_image, $bio, $facebook_url, $linkedin_url, $instagram_url, $status, $id]);

        if ($success) {
            log_activity("Updated team member: {$name}", 'Team Members');
            return $this->json('success', 'Team member details updated successfully.', ['redirect' => BASE_URL . 'admin/team-members']);
        }
        return $this->json('error', 'Failed to update team member.');
    }

    public function delete() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);

        $db = Database::connect();
        $stmt = $db->prepare("SELECT `name` FROM `team_members` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $name = $stmt->fetchColumn();

        $stmt = $db->prepare("DELETE FROM `team_members` WHERE `id` = ?");
        if ($stmt->execute([$id])) {
            log_activity("Deleted team member: {$name}", 'Team Members');
            return $this->json('success', 'Team member deleted successfully.');
        }
        return $this->json('error', 'Failed to delete team member.');
    }

    public function toggleStatus() {
        $this->validateMethod('POST');
        $id = intval($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        $db = Database::connect();
        $stmt = $db->prepare("UPDATE `team_members` SET `status` = ? WHERE `id` = ?");
        if ($stmt->execute([$status, $id])) {
            $stmt = $db->prepare("SELECT `name` FROM `team_members` WHERE `id` = ? LIMIT 1");
            $stmt->execute([$id]);
            $name = $stmt->fetchColumn();
            
            log_activity("Toggled status of team member {$name} to {$status}", 'Team Members');
            return $this->json('success', "Team member status updated to {$status}.");
        }
        return $this->json('error', 'Failed to update status.');
    }

    public function bulkDelete() {
        $this->validateMethod('POST');
        $ids = $_POST['ids'] ?? [];

        if (empty($ids)) {
            return $this->json('error', 'No team members selected.');
        }

        $ids = array_map('intval', $ids);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        
        $db = Database::connect();
        $stmt = $db->prepare("DELETE FROM `team_members` WHERE `id` IN ($placeholders)");
        if ($stmt->execute($ids)) {
            log_activity("Bulk deleted team members. Count: " . count($ids), 'Team Members');
            return $this->json('success', 'Selected team members deleted successfully.');
        }
        return $this->json('error', 'Failed to delete selected team members.');
    }
}
?>
