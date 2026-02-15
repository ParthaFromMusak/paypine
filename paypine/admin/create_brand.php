<?php include "include/header.php"; ?>
<h3>Create Brand</h3>
<form action="process/brand_process.php" method="post" class="p-4">
  <div class="mb-3">
    <label for="brand_name" class="form-label">Brand Name</label>
    <input type="text" name="brand_name" id="brand_name" class="form-control" placeholder="Brand Name" required>
  </div>

  <div class="mb-3">
    <label for="logo_url" class="form-label">Brand Logo URL</label>
    <input type="url" name="logo_url" id="logo_url" class="form-control" placeholder="Brand Logo URL">
  </div>

  <div class="mb-3">
    <label for="website" class="form-label">Website</label>
    <input type="url" name="website" id="website" class="form-control" placeholder="Website">
  </div>

  <div class="mb-3">
    <label for="primary_color" class="form-label">Primary Color</label>
    <input type="text" name="primary_color" id="primary_color" class="form-control" placeholder="Primary Color">
  </div>

  <div class="mb-3">
    <label for="secondary_color" class="form-label">Secondary Color</label>
    <input type="text" name="secondary_color" id="secondary_color" class="form-control" placeholder="Secondary Color">
  </div>

  <div class="mb-3">
    <label for="upi_id" class="form-label">UPI ID</label>
    <input type="text" name="upi_id" id="upi_id" class="form-control" placeholder="UPI ID">
  </div>

  <div class="mb-3">
    <label for="company_name" class="form-label">Company Name</label>
    <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Company Name">
  </div>

  <div class="mb-3">
    <label for="acc_type" class="form-label">Account Type</label>
    <select name="acc_type" id="acc_type" class="form-select" required>
      <option value="0">Savings Account</option>
      <option value="1">Current Account</option>
    </select>
  </div>

  <button type="submit" class="btn btn-primary">Save</button>
</form>

<?php include "include/footer.php"; ?>
