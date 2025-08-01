<?php
// DB Config
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'dbjw';

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die('Database connection failed.');
}

// Helpers
function sanitize($conn, $value) {
    return $conn->real_escape_string(trim($value));
}

// Validate required fields
$required = ['full_name', 'email', 'phone', 'booking_type', 'item_name', 'quantity', 'downpayment_type'];

foreach ($required as $field) {
    if (empty($_POST[$field])) {
        die('Missing required field: ' . htmlspecialchars($field));
    }
}

// Collect & sanitize input
$full_name         = sanitize($conn, $_POST['full_name']);
$email             = sanitize($conn, $_POST['email']);
$phone             = sanitize($conn, $_POST['phone']);
$booking_type      = sanitize($conn, $_POST['booking_type']);
$item_id           = intval($_POST['item_id']);
$item_name         = sanitize($conn, $_POST['item_name']);
$quantity          = intval($_POST['quantity']);
$adult_count       = isset($_POST['adult_count']) ? intval($_POST['adult_count']) : 0;
$child_count       = isset($_POST['child_count']) ? intval($_POST['child_count']) : 0;
$downpayment_type  = sanitize($conn, $_POST['downpayment_type']);
$special_requests  = isset($_POST['special_requests']) ? sanitize($conn, $_POST['special_requests']) : '';

$reservation_amt   = str_replace(['₱', ','], '', $_POST['reservation_amount'] ?? '0');
$balance_amt       = str_replace(['₱', ','], '', $_POST['balance_amount'] ?? '0');

$status            = 'pending';

$checkin_date      = !empty($_POST['checkin_date']) ? sanitize($conn, $_POST['checkin_date']) : null;
$checkout_date     = !empty($_POST['checkout_date']) ? sanitize($conn, $_POST['checkout_date']) : null;
$booking_date      = !empty($_POST['booking_date']) ? sanitize($conn, $_POST['booking_date']) : null;

// Handle GCash proof upload
$gcash_proof = '';
$upload_dir = __DIR__ . '/uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if (isset($_FILES['gcash_proof']) && $_FILES['gcash_proof']['error'] === UPLOAD_ERR_OK) {
    $tmp_name = $_FILES['gcash_proof']['tmp_name'];
    $original_name = basename($_FILES['gcash_proof']['name']);
    $ext = pathinfo($original_name, PATHINFO_EXTENSION);
    $new_filename = uniqid('gcash_', true) . '.' . $ext;
    $destination = $upload_dir . $new_filename;

    if (move_uploaded_file($tmp_name, $destination)) {
        $gcash_proof = 'uploads/' . $new_filename;
    } else {
        die('Error uploading GCash proof.');
    }
} else {
    die('GCash proof file is required.');
}

// Calculate total
$total_amount = floatval($reservation_amt) + floatval($balance_amt);

// Insert record
$stmt = $conn->prepare("
    INSERT INTO wp_jacobswell_bookings (
        full_name, email, phone, booking_type, item_id, item_name, quantity,
        adult_count, child_count, checkin_date, checkout_date, booking_date,
        total_amount, downpayment_type, downpayment_paid, gcash_proof,
        special_requests, status, created_at, reservation_amount, balance_amount
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?)
");

if (!$stmt) {
    die('Database error.');
}

$stmt->bind_param(
    'ssssisiiissssdssssdd',
    $full_name,
    $email,
    $phone,
    $booking_type,
    $item_id,
    $item_name,
    $quantity,
    $adult_count,
    $child_count,
    $checkin_date,
    $checkout_date,
    $booking_date,
    $total_amount,
    $downpayment_type,
    $reservation_amt,
    $gcash_proof,
    $special_requests,
    $status,
    $reservation_amt,
    $balance_amt
);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();

    // Redirect to form with ?booking=success
    header('Location: /book-now?booking=success');
    exit;
} else {
    die('Failed to save booking.');
}
?>
