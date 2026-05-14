<?php
// admin/api/delete_donation.php
require_once dirname(__DIR__, 2) . '/config/admin.php';
session_name(ADMIN_SESSION_NAME); session_start();
if (empty($_SESSION['admin_logged_in'])) { http_response_code(403); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }

require_once dirname(__DIR__, 2) . '/config/db.php';
$id       = (int)($_POST['id'] ?? 0);
$redirect = $_POST['redirect'] ?? '/humanity_link/admin/donations.php';

if ($id > 0) {
    try {
        $pdo  = getDB();
        $stmt = $pdo->prepare("DELETE FROM donations WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $_SESSION['flash_success'] = 'Donation record #' . $id . ' deleted successfully.';
    } catch (PDOException $e) {
        $_SESSION['flash_error'] = 'Could not delete record. Please try again.';
    }
}
header('Location: ' . $redirect); exit;