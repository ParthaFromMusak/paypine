<?php include "include/header.php"; ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <h3>Login</h3>
        <form action="process/login_process.php" method="post">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <button type="submit" class="btn btn-primary mt-3">Login</button>
        </form>
    </div>
</div>
<?php include "include/footer.php"; ?>
