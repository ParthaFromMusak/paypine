<?php 

 error_reporting(E_ALL);
 ini_set("display_errors", 1);
include "include/header.php"; 
include "db.php";

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$query = "SELECT p.*, b.brand_name 
          FROM custom_ad_credit_orders p 
          JOIN brands b ON p.brand_id = b.id 
          WHERE p.user_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h3>🔗 AdCredit Payment Links</h3>

<table class="table table-bordered table-striped table-responsive">
    <thead class="thead-dark">
        <tr>
            <th>Business Name</th>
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
                <td><?= htmlspecialchars($row['business_name']) ?></td>
                <td><?= htmlspecialchars($row['brand_name']) ?></td>
                <td>
                    <span style="text-decoration: line-through;">₹<?= number_format($row['total_amount'], 2) ?></span><br>
                    ₹<?= number_format($row['total_amount'], 2) ?>
                </td>
                <td>
            
                    <select id="order_status_<?= $row['id'] ?>" class="form-select" style="width: 250px;"
        onchange="confirmStatusChange(this, <?= $row['id'] ?>)">
    <option value="1" <?= $row['order_status'] == 1 ? 'selected' : '' ?> class="bg-warning text-dark">
        Processing
    </option>
    <option value="2" <?= $row['order_status'] == 2 ? 'selected' : '' ?> class="bg-success text-white">
        Payment Received
    </option>
    <option value="3" <?= $row['order_status'] == 3 ? 'selected' : '' ?> class="bg-danger text-white">
        Canceled
    </option>
</select>
                </td>
                <td><?= date("d M Y, H:i", strtotime($row['created_at'])) ?></td>
                <td>
                    <input type="text" class="form-control copy-link" value="https://pay.pinemedicare.com/checkout.php?q=<?= $row['order_hash'] ?>" readonly>
                    <button class="btn btn-sm btn-primary copy-btn mt-1">Copy</button>
                </td>
                <td>
                    <a href="https://pay.pinemedicare.com/checkout.php?q=<?= $row['order_hash'] ?>" class="btn btn-sm btn-info" target="_blank">🔍 View</a>
                    <a href="pprocess/delete_payment.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger delete-btn">🗑 Delete</a>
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
<script>
function confirmStatusChange(selectElement, id) {
    const newStatus = selectElement.value;
    const label = selectElement.options[selectElement.selectedIndex].text;

    if (confirm(`Are you sure you want to change status to "${label}"?`)) {
        // AJAX to update in database
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "process/update_status.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.onload = function () {
            if (xhr.status === 200) {
                alert("✅ Status updated successfully.");
            } else {
                alert("❌ Failed to update status.");
            }
        };
        xhr.send("order_id=" + id + "&new_status=" + newStatus);
    } else {
        // Revert to previous value if cancelled
        selectElement.value = selectElement.getAttribute("data-original");
    }
}
</script>
<?php include "include/footer.php"; ?>
