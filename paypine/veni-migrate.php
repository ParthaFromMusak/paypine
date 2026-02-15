<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB1 Connection (Source)
$db1 = new mysqli("localhost", "u157752058_starcast", "7wI10F;k;Zt3", "u157752058_starcast");

// DB2 Connection (Target)
$db2 = new mysqli("localhost", "u157752058_pay", "mn8kQ5?V", "u157752058_pay");

if ($db1->connect_error || $db2->connect_error) {
    die("Connection failed: " . $db1->connect_error . " / " . $db2->connect_error);
}

if (!isset($_GET['q'])) {
    die("Missing hashid");
}

$hashid = $_GET['q'];

// Fetch the record from DB1
$stmt1 = $db1->prepare("SELECT id, session_id, staff_id, order_hash, selected_units, total_credits, bsns_email, subtotal, gst_amount, total_amount, business_name, phone_number, gst_number, gst_certificate_path, billing_address, payment_method, order_status, created_at, updated_at FROM custom_ad_credit_orders WHERE order_hash = ?");
$stmt1->bind_param("s", $hashid);
$stmt1->execute();
$result = $stmt1->get_result();

if ($result->num_rows === 0) {
    die("No matching order found in DB1.");
}

$data = $result->fetch_assoc();

// Set order_status to 3 before inserting
$status = 1;

// Insert into DB2
$stmt2 = $db2->prepare("
    INSERT INTO custom_ad_credit_orders 
    (session_id, staff_id, order_hash, selected_units, total_credits, subtotal, gst_amount, total_amount, business_name, bsns_email, phone_number, gst_number, gst_certificate_path, billing_address, payment_method, order_status, created_at, updated_at) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt2->bind_param(
    "sissddddssssssssss",
    $data['session_id'],
    $data['staff_id'],
    $data['order_hash'],
    $data['selected_units'],
    $data['total_credits'],
    $data['subtotal'],
    $data['gst_amount'],
    $data['total_amount'],
    $data['business_name'],
    $data['bsns_email'],
    $data['phone_number'],
    $data['gst_number'],
    $data['gst_certificate_path'],
    $data['billing_address'],
    $data['payment_method'],
    $status,
    $data['created_at'],
    $data['updated_at']
);

if (!$stmt2->execute()) {
    die("DB2 Insert Error: " . $stmt2->error);
}

// Update order_status in DB1
$update1 = $db1->prepare("UPDATE custom_ad_credit_orders SET order_status = ? WHERE order_hash = ?");
$update1->bind_param("is", $status, $hashid);
$update1->execute();

// Update order_status in DB2
$update2 = $db2->prepare("UPDATE custom_ad_credit_orders SET order_status = ? WHERE order_hash = ?");
$update2->bind_param("is", $status, $hashid);
$update2->execute();

// Redirect to payment URL
header("Location: https://pay.pinemedicare.com/checkout.php?q=" . urlencode($hashid));
exit();
?>
