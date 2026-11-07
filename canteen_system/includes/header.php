<?php

if (session_status() === PHP_SESSION_NONE) {

    session_start();

}

// Shared helper functions (e(), cart_total(), ...)

include_once __DIR__ . '/functions.php';

// Determine path depth for assets

$path = (strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false) ? '../' : './';

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#1c1917">

    <title>Canteen Management System</title>

    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E%F0%9F%8D%94%3C/text%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo $path; ?>assets/css/style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>

<body>



<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">

  <div class="container">

    <a class="navbar-brand" href="<?php echo $path; ?>index.php"><span class="brand-mark">🍔</span> Campus Canteen</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">

      <span class="navbar-toggler-icon"></span>

    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav ms-auto align-items-lg-center">

        <li class="nav-item"><a class="nav-link" href="<?php echo $path; ?>index.php"><i class="fas fa-house me-1"></i> Home</a></li>

        <li class="nav-item"><a class="nav-link" href="<?php echo $path; ?>menu.php"><i class="fas fa-utensils me-1"></i> Menu</a></li>

       

        <?php if(isset($_SESSION['user_id'])): ?>

            <li class="nav-item"><a class="nav-link" href="<?php echo $path; ?>cart.php"><i class="fas fa-cart-shopping me-1"></i> Cart <span class="badge bg-danger"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span></a></li>

            <li class="nav-item"><a class="nav-link" href="<?php echo $path; ?>order_history.php"><i class="fas fa-receipt me-1"></i> My Orders</a></li>

            <?php if($_SESSION['role'] == 'admin'): ?>

                <li class="nav-item"><a class="nav-link text-warning" href="<?php echo $path; ?>admin/dashboard.php"><i class="fas fa-gauge-high me-1"></i> Admin Panel</a></li>

            <?php endif; ?>

            <li class="nav-item"><a class="nav-link btn btn-danger btn-sm text-white ms-2" href="<?php echo $path; ?>logout.php"><i class="fas fa-right-from-bracket me-1"></i> Logout</a></li>

        <?php else: ?>

            <li class="nav-item"><a class="nav-link" href="<?php echo $path; ?>login.php"><i class="fas fa-right-to-bracket me-1"></i> Login</a></li>

            <li class="nav-item"><a class="nav-link btn btn-primary btn-sm text-white ms-lg-2" href="<?php echo $path; ?>register.php">Register</a></li>

        <?php endif; ?>

      </ul>

    </div>

  </div>

</nav>

<div class="container mt-4 mb-5 page-main">
