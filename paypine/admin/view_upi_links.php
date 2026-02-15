<?php 
include "include/header.php"; 
include "db.php";

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$query = "SELECT p.id, p.hashid, p.client_name, p.total_amount, p.discounted_amount, p.status, p.created_at, b.brand_name 
          FROM payments p 
          JOIN brands b ON p.brand_id = b.id 
          WHERE p.user_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h3>🔗 Your UPI Payment Links</h3>

<table class="table table-bordered table-striped table-responsive">
    <thead class="thead-dark">
        <tr>
            <th>Client Name</th>
            <th>Pay Account</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Link</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['client_name']) ?></td>
                <td><?= htmlspecialchars($row['brand_name']) ?></td>
                <td>
                    <span style="text-decoration: line-through;">₹<?= number_format($row['total_amount'], 2) ?></span><br>
                    ₹<?= number_format($row['discounted_amount'], 2) ?>
                </td>
                <td>
                    <span class="badge bg-<?= ($row['status'] == 'Completed') ? 'success' : 'warning' ?>">
                        <?= htmlspecialchars($row['status']) ?>
                    </span>
                </td>
                <td><?= date("d M Y, H:i", strtotime($row['created_at'])) ?></td>
                <td>
                    <input type="text" class="form-control copy-link" value="https://pay.pinemedicare.com/?q=<?= $row['hashid'] ?>" readonly>
                    <button class="btn btn-sm btn-primary copy-btn mt-1">Copy</button>
                </td>
                <td>
                    <a href="https://pay.pinemedicare.com/?q=<?= $row['hashid'] ?>" class="btn btn-sm btn-info" target="_blank">🔍 View</a>
                    <a href="process/delete_payment.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger delete-btn">🗑 Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<script>
    document.querySelectorAll('.copy-btn').forEach((btn) => {
        btn.addEventListener('click', function () {
            let input = this.previousElementSibling;
            input.select();
            document.execCommand("copy");
            alert("Copied: " + input.value);
        });
    });

    document.querySelectorAll('.delete-btn').forEach((btn) => {
        btn.addEventListener('click', function (e) {
            if (!confirm("Are you sure you want to delete this payment link?")) {
                e.preventDefault();
            }
        });
    });
</script>

<?php include "include/footer.php"; ?>
