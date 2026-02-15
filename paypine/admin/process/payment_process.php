<?php
include "../db.php";


function generateHashId() {
    return substr(str_shuffle(md5(time() . rand())), 0, 10);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = "1";
    $client_name = $_POST['client_name'];
    $service_description = $_POST['service_description'];
    $total_amount = $_POST['total_amount'];
    $discounted_amount = $_POST['discounted_amount'] ?? 0;
    $brand_id = $_POST['brand_id'];
    $invoice_link = $_POST['invoice_link'];
    $thirdparty_id = $_POST['thirdparty_id'];
    $status = $_POST['status'];
    $payment_time = $_POST['payment_time'];
    $hashid = generateHashId();

    $query = "INSERT INTO payments (hashid, user_id, client_name, service_description, total_amount, discounted_amount, brand_id, invoice_link, thirdparty_id, status, payment_time) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sisssddssss", $hashid, $user_id, $client_name, $service_description, $total_amount, $discounted_amount, $brand_id, $invoice_link, $thirdparty_id, $status, $payment_time);

    if ($stmt->execute()) {
        echo "Payment link created successfully: <a href='../?q=$hashid' target='_blank'>https://pay.10m.in/?q=$hashid</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
