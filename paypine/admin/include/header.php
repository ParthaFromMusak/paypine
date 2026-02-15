<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    // If not logged in and this is not login/register page, redirect
    if (basename($_SERVER['PHP_SELF']) != 'login.php' && basename($_SERVER['PHP_SELF']) != 'register.php') {
        header("Location: login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pay10m</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
<?php 
$basepath = "https://pay.pinemedicare.com/admin"; 
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= $basepath ?>/">Admin Panel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <?php if (isset($_SESSION['user_id'])): ?>
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $basepath ?>/dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $basepath ?>/create_brand.php">Create Brand</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $basepath ?>/view_brands.php">View Brands</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $basepath ?>/create_payment.php">Create PayLinks</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $basepath ?>/view_upi_links.php">View PayLinks</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $basepath ?>/view_adcredit_paylinks.php">View AdCredit PayLinks</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <button class="nav-link btn btn-primary text-white px-3" id="shareImage">Download</button>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-danger text-white px-3" href="<?= $basepath ?>/logout.php">Logout</a>
                    </li>
                </ul>
            <?php else: ?>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link btn btn-success text-white px-3 me-2" href="<?= $basepath ?>/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary text-white px-3" href="<?= $basepath ?>/register.php">Signup</a>
                    </li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container mt-4" id="payment-container">
