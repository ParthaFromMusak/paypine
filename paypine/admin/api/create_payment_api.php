<?php
include "../db.php";

header("Content-Type: application/json");

// Read the raw POST request body
$input = json_decode(file_get_contents("php://input"), true);

if (!isset($input['api_token'])) {
    die(json_encode(["status" => "error", "message" => "API token required"]));
}

$api_token = $input['api_token'];

// Verify API Token
$query = "SELECT id, brand_id FROM users WHERE api_token = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $api_token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die(json_encode(["status" => "error", "message" => "Invalid API token"]));
}

$user = $result->fetch_assoc();
$user_id = $user['id'];
$brand_id = $user['brand_id']; // The brand selected when generating the token

// Extract payment details
$client_name = trim($input['client_name']);
$service_description = trim($input['service_description']);
$total_amount = floatval($input['total_amount']);
$discounted_amount = floatval($input['discounted_amount']);
$invoice_link = trim($input['invoice_link']);
$thirdparty_id = trim($input['thirdparty_id']);
$status = "Pending";
$payment_time = trim($input['payment_time']);
$created_at = date("Y-m-d H:i:s");
$hashid = bin2hex(random_bytes(5)); // Generate unique payment link ID

// Insert into `payments` table
$query = "INSERT INTO payments (user_id, brand_id, client_name, service_description, total_amount, discounted_amount, invoice_link, thirdparty_id, status, payment_time, created_at, hashid) 
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($query);
$stmt->bind_param("iissddssssss", $user_id, $brand_id, $client_name, $service_description, $total_amount, $discounted_amount, $invoice_link, $thirdparty_id, $status, $payment_time, $created_at, $hashid);

if ($stmt->execute()) {
    die(json_encode(["status" => "success", "payment_url" => "https://pay.10m.in/?q=" . $hashid]));
} else {
    die(json_encode(["status" => "error", "message" => "Failed to create payment link"]));
}
?>
