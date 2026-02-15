<?php
include 'db.php';
include 'include/header.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Invalid brand ID.</div></div>";
    include 'include/footer.php';
    exit();
}

$brand_id = intval($_GET['id']);
$user_id = $_SESSION['user_id']; // Get logged-in user ID

$query = "SELECT * FROM brands WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $brand_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$brand = $result->fetch_assoc();

if (!$brand) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Brand not found or unauthorized.</div></div>";
    include 'include/footer.php';
    exit();
}
?>

<div class="container mt-4">
    <h2>Edit Brand</h2>
    <form action="../process/update_brand_process.php" method="POST">
        <input type="hidden" name="id" value="<?= $brand['id'] ?>">

        <div class="form-group">
            <label>Brand Name:</label>
            <input type="text" name="brand_name" class="form-control" value="<?= htmlspecialchars($brand['brand_name']) ?>" required>
        </div>
        <div class="form-group">
            <label>Brand Logo URL:</label>
            <input type="url" name="brand_logo" class="form-control" value="<?= htmlspecialchars($brand['logo_url']) ?>" required>
        </div>
        <div class="form-group">
            <label>Brand Website:</label>
            <input type="url" name="brand_website" class="form-control" value="<?= htmlspecialchars($brand['website']) ?>" required>
        </div>
        <div class="form-group">
            <label>Primary Color:</label>
            <input type="text" name="brand_primary_color" class="form-control" value="<?= htmlspecialchars($brand['primary_color']) ?>" required>
        </div>
        <div class="form-group">
            <label>Secondary Color:</label>
            <input type="text" name="brand_secondary_color" class="form-control" value="<?= htmlspecialchars($brand['secondary_color']) ?>" required>
        </div>
        <div class="form-group">
            <label>UPI ID:</label>
            <input type="text" name="upi_id" class="form-control" value="<?= htmlspecialchars($brand['upi_id']) ?>" required>
        </div>
        <div class="form-group">
            <label>Company Name:</label>
            <input type="text" name="company_name" class="form-control" value="<?= htmlspecialchars($brand['company_name']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Brand</button>
        <a href="view_brands.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include 'include/footer.php'; ?>
