<?php
include "../db.php";
session_start();

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    die("Unauthorized access.");
}

$payment_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Ensure the payment belongs to the logged-in user
$query = "DELETE FROM payments WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $payment_id, $user_id);

if ($stmt->execute()) {
    header("Location: ../view_upi_links.php?deleted=success");
} else {
    echo "Error: " . $conn->error;
}
?>
