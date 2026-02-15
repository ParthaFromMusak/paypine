<?php
include "../db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    die(json_encode(["status" => "error", "message" => "Unauthorized access"]));
}

$user_id = $_SESSION['user_id'];
$brand_id = intval($_POST['brand_id']); // Get brand selected by the user

// Generate a unique API token
$api_token = bin2hex(random_bytes(32)); // Secure 64-character token

// Update the user record with the API token
$query = "UPDATE users SET api_token = ? WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("si", $api_token, $user_id);

if ($stmt->execute()) {
    die(json_encode(["status" => "success", "api_token" => $api_token]));
} else {
    die(json_encode(["status" => "error", "message" => "Failed to generate token"]));
}
?>
