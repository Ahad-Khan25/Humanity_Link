<?php
// ============================================================
//  api/submit_donation.php  —  Donation Form Handler
//  Accepts POST (JSON or form-data), validates, inserts to DB
// ============================================================

header('Content-Type: application/json; charset=utf-8');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

// Load DB connection (two levels up from /api/)
require_once __DIR__ . '/../config/db.php';

// ─── Input sanitization helper ───────────────────────────
function clean(string $val): string {
    return htmlspecialchars(trim($val), ENT_QUOTES, 'UTF-8');
}

// ─── Collect & validate inputs ───────────────────────────
$donor_name = clean($_POST['donor_name'] ?? '');
$phone      = clean($_POST['phone']      ?? '');
$email      = trim($_POST['email']       ?? '');
$amount     = trim($_POST['amount']      ?? '');
$message    = clean($_POST['message']    ?? '');

$errors = [];

if (empty($donor_name) || mb_strlen($donor_name) < 2) {
    $errors[] = 'Please enter a valid full name (at least 2 characters).';
}
if (mb_strlen($donor_name) > 150) {
    $errors[] = 'Name is too long (max 150 characters).';
}

if (empty($phone)) {
    $errors[] = 'Phone number is required.';
}
if (!preg_match('/^[\d\s\+\-\(\)]{7,20}$/', $phone)) {
    $errors[] = 'Please enter a valid phone number.';
}

if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if (mb_strlen($email) > 200) {
    $errors[] = 'Email address is too long.';
}

if (!is_numeric($amount) || (float)$amount < 100) {
    $errors[] = 'Minimum donation amount is PKR 100.';
}
if ((float)$amount > 10000000) {
    $errors[] = 'Donation amount exceeds maximum limit.';
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// ─── Insert into database (prepared statement) ───────────
try {
    $pdo = getDB();

    $stmt = $pdo->prepare("
        INSERT INTO donations (donor_name, phone, email, amount, message)
        VALUES (:donor_name, :phone, :email, :amount, :message)
    ");

    $stmt->execute([
        ':donor_name' => $donor_name,
        ':phone'      => $phone,
        ':email'      => (!empty($email) ? $email : null),
        ':amount'     => (float)$amount,
        ':message'    => (!empty($message) ? $message : null),
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Thank you, ' . $donor_name . '! Your donation of PKR ' . number_format((float)$amount, 0) . ' has been recorded. JazakAllah Khair!'
    ]);

} catch (PDOException $e) {
    error_log('Donation insert error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'A server error occurred. Please try again.']);
}
