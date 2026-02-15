<?php include "include/header.php"; ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <h3>Register</h3>
        <form action="process/register_process.php" method="post">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
            <input type="email" name="email" class="form-control" placeholder="Email" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <button type="submit" class="btn btn-primary mt-3">Register</button>
        </form>
    </div>
</div>
<?php include "include/footer.php"; ?>
