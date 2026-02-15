<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = "1";

    $brand_name = $_POST['brand_name'];
    $brand_logo = $_POST['logo_url'];
    $brand_website = $_POST['website'];
    $primary_color = $_POST['primary_color'];
    $secondary_color = $_POST['secondary_color'];
    $upi_id = $_POST['upi_id'];
    $company_name = $_POST['company_name'];
    $acc_type = $_POST['acc_type'];
    $created_at = date("Y-m-d H:i:s");

    $query = "INSERT INTO brands (brand_name, logo_url, website, primary_color, secondary_color, upi_id, company_name, acc_type, user_id, created_at) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssssssss", $brand_name, $brand_logo, $brand_website, $primary_color, $secondary_color, $upi_id, $company_name, $acc_type, $user_id, $created_at);

    if ($stmt->execute()) {
        header("Location: ../create_brand.php?success=Brand created successfully");
    } else {
        echo "Error: " . $stmt->error;
    }
} else {
    header("Location: ../create_brand.php");
}
?>
