<?php
// book-room.php

ini_set('display_errors', 1);
error_reporting(E_ALL);

// DB connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dbjw";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Database connection failed.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name        = trim($_POST["full_name"] ?? '');
    $email            = trim($_POST["email"] ?? '');
    $phone            = trim($_POST["phone"] ?? '');
    $booking_type     = trim($_POST["booking_type"] ?? '');
    $item_id          = intval($_POST["item_id"] ?? 0);
    $quantity         = intval($_POST["quantity"] ?? 1);
    $adult_count      = intval($_POST["adult_count"] ?? 0);
    $child_count      = intval($_POST["child_count"] ?? 0);
    $downpayment_type = trim($_POST["downpayment_type"] ?? '20%');
    $special_requests = trim($_POST["special_requests"] ?? '');

    function parse_currency($value) {
        return floatval(str_replace(['₱', ',', ' '], '', $value));
    }

    $reservation_amount = parse_currency($_POST["reservation_amount"] ?? '0');
    $balance_amount     = parse_currency($_POST["balance_amount"] ?? '0');
    $total_amount       = $reservation_amount + $balance_amount;
    $downpayment_paid   = $reservation_amount;

    $checkin_date   = $_POST["checkin_date"] ?? '';
    $checkout_date  = $_POST["checkout_date"] ?? '';
    $booking_date   = $_POST["booking_date"] ?? '';

    // Handle file upload
    $gcash_proof_name = '';
    if (isset($_FILES["gcash_proof"]) && $_FILES["gcash_proof"]["error"] === UPLOAD_ERR_OK) {
        $upload_dir = __DIR__ . "/uploads/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        $file_tmp = $_FILES["gcash_proof"]["tmp_name"];
        $file_ext = pathinfo($_FILES["gcash_proof"]["name"], PATHINFO_EXTENSION);
        $gcash_proof_name = 'gcash_' . time() . '.' . $file_ext;

        move_uploaded_file($file_tmp, $upload_dir . $gcash_proof_name);
    }

    $stmt = $conn->prepare("
        INSERT INTO wp_jacobswell_bookings (
            full_name, email, phone, booking_type,
            item_id, quantity, adult_count, child_count,
            gcash_proof, downpayment_type, special_requests,
            reservation_amount, balance_amount, total_amount, downpayment_paid,
            checkin_date, checkout_date, booking_date
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        die("Error: SQL prepare failed.");
    }

    $stmt->bind_param(
        "ssssiiiisssddddsss",
        $full_name,
        $email,
        $phone,
        $booking_type,
        $item_id,
        $quantity,
        $adult_count,
        $child_count,
        $gcash_proof_name,
        $downpayment_type,
        $special_requests,
        $reservation_amount,
        $balance_amount,
        $total_amount,
        $downpayment_paid,
        $checkin_date,
        $checkout_date,
        $booking_date
    );

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        $redirect_url = "http://{$_SERVER['HTTP_HOST']}/jacobswell/book-now?booking=success";
		header("Location: http://localhost/jacobswell/book-now?booking=success");
        exit;
    } else {
        echo "<h3>We're sorry. There was an error processing your booking.</h3>";
        $stmt->close();
        $conn->close();
        exit;
    }
}

echo "<h3>Invalid request method.</h3>";
exit;
