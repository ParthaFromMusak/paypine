

<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);



include "include/header.php"; 
include "db.php";

if (!isset($_GET['q'])) {
    die("Invalid request.");
}

$hashid = $_GET['q'];

$query = "SELECT p.client_name, p.service_description, p.total_amount, p.discounted_amount, p.status, p.created_at, 
                 b.brand_name, COALESCE(b.logo_url, '') AS brand_logo, COALESCE(b.upi_id, '') AS upi_id 
          FROM payments p 
          LEFT JOIN brands b ON p.brand_id = b.id 
          WHERE p.hashid = ?";


$stmt = $conn->prepare($query);
$stmt->bind_param("s", $hashid);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Payment link not found.");
}

$data = $result->fetch_assoc();
?>

<div class="card">
    <div class="card-header text-center">
        <h3>💳 Payment Details</h3>
    </div>
    <div class="card-body">
        <div class="text-center">
            <img src="<?= $data['brand_logo'] ?>" alt="<?= $data['brand_name'] ?>" style="max-height: 80px;">
            <h4><?= $data['brand_name'] ?></h4>
        </div>

        <p><strong>Client:</strong> <?= $data['client_name'] ?></p>
        <p><strong>Service:</strong> <?= $data['service_description'] ?></p>
        <p><strong>Total Amount:</strong> ₹<?= number_format($data['total_amount'], 2) ?></p>
        <p><strong>Discounted Amount:</strong> ₹<?= number_format($data['discounted_amount'], 2) ?></p>
        <p><strong>Status:</strong> <span class="badge badge-<?= ($data['status'] == 'Completed') ? 'success' : 'warning' ?>">
            <?= $data['status'] ?>
        </span></p>
        <p><strong>Created At:</strong> <?= date("d M Y, H:i", strtotime($data['created_at'])) ?></p>
        <p><strong>Brand UPI ID:</strong> <span class="text-primary"><?= $data['upi_id'] ?></span></p>

        <div class="text-center mt-3">
            <a href="upi://pay?pa=<?= urlencode($data['upi_id']) ?>&pn=<?= urlencode($data['brand_name']) ?>&am=<?= $data['total_amount'] ?>" class="btn btn-success btn-lg">
                Pay Now 🚀
            </a>
        </div>
    </div>
</div>

<?php include "include/footer.php"; ?>
