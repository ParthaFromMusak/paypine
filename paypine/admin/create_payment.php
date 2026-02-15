<?php 
include "include/header.php"; 
include "db.php";

$user_id = "1";
$result = $conn->query("SELECT id, brand_name, acc_type FROM brands");
?>

<h3>Create Payment Link</h3>
<form action="process/payment_process.php" method="post">
    <input type="text" name="client_name" class="form-control" placeholder="Client Name" required>
    <textarea name="service_description" class="form-control" placeholder="Service Description" required></textarea>
    
    <select name="brand_id" class="form-control" required>
        <option value="">Select Brand</option>
        <?php while ($row = $result->fetch_assoc()): ?>
            <option value="<?= $row['id'] ?>"><?= $row['brand_name'] ?></option>
        <?php endwhile; ?>
    </select>
    
    <input type="number" step="0.01" name="total_amount" class="form-control" placeholder="Total Amount" required>
    <input type="number" step="0.01" name="discounted_amount" class="form-control" placeholder="Discounted Amount">
    <br>
    <div class="alert alert-warning">If your UPI ID is linked to a savings account, you can collect up to ₹2,000 via link.</div>
    
    <input type="url" name="invoice_link" class="form-control" placeholder="Invoice Link">
    <input type="text" name="thirdparty_id" class="form-control" placeholder="Third Party ID">
    
    <select name="status" class="form-control">
        <option value="Pending">Pending</option>
        <option value="Completed">Completed</option>
        <option value="Failed">Failed</option>
    </select>

    <select name="payment_time" class="form-control">
        <option value="Part Payment">Part Payment</option>
        <option value="One Time">One Time</option>
        <option value="Monthly">Monthly</option>
        <option value="Half Yearly">Half Yearly</option>
        <option value="Annually">Annually</option>
    </select>

    <button type="submit" class="btn btn-primary mt-3">Generate Payment Link</button>
</form>

<?php include "include/footer.php"; ?>
