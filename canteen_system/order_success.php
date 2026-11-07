<?php include 'includes/header.php'; ?>
<div class="success-wrap">
    <div class="success-circle"><i class="fas fa-check"></i></div>
    <h1 class="mt-3">Order Placed Successfully!</h1>
    <p class="text-muted mb-3">Thank you! We're getting your food ready.</p>
    <p class="order-id-pill">Order ID: #<?php echo isset($_GET['id']) ? intval($_GET['id']) : 0; ?></p>
    <div class="mt-4 d-flex justify-content-center gap-2 flex-wrap">
        <a href="menu.php" class="btn btn-primary"><i class="fas fa-utensils me-1"></i> Order More</a>
        <a href="order_history.php" class="btn btn-secondary"><i class="fas fa-receipt me-1"></i> My Orders</a>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
