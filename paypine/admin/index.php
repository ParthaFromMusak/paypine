<?php
if (isset($_GET['q'])) {
    include "view_payment.php";
    exit;
}
include "include/header.php";
?>

<h3>Welcome to Pay10m</h3>
<p>Create and share branded payment links easily.</p>

<?php include "include/footer.php"; ?>
