<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<?php include "include/header.php"; ?>
<h3>Dashboard</h3>
<a href="create_brand.php" class="btn btn-info">Create Brand</a>
<a href="create_payment.php" class="btn btn-success">Create Payment Link</a>
<?php include "include/footer.php"; ?>
