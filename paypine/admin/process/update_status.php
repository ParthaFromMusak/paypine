<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "../db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = intval($_POST['order_id']);
    $new_status = intval($_POST['new_status']);

    $stmt = $conn->prepare("UPDATE custom_ad_credit_orders SET order_status = ? WHERE id = ?");
    $stmt->bind_param("ii", $new_status, $order_id);

    if ($stmt->execute()) {
        echo "success";
    } else {
        http_response_code(500);
        echo "error";
    }
}
?>
