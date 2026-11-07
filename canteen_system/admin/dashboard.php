<?php 
include '../includes/db.php'; 
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// admin check runs BEFORE any output (also works when user is not logged in)
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header("Location: ../login.php"); exit(); }

include '../includes/header.php'; 
?>
<div class="page-title"><span class="ico"><i class="fas fa-gauge-high"></i></span><h2>Admin Dashboard</h2></div>
<div class="admin-subnav">
    <a href="dashboard.php" class="active"><i class="fas fa-gauge-high me-1"></i> Dashboard</a>
    <a href="manage_food.php"><i class="fas fa-burger me-1"></i> Manage Food</a>
    <a href="manage_orders.php"><i class="fas fa-clipboard-list me-1"></i> Manage Orders</a>
</div>
<div class="row mt-4 g-4">
    <div class="col-md-4">
        <div class="card stat-card text-white bg-primary mb-3">
            <div class="card-body p-4">
                <h5 class="card-title">Total Orders</h5>
                <h3><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders")); ?></h3>
                <i class="fas fa-bag-shopping stat-ico"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card text-white bg-success mb-3">
            <div class="card-body p-4">
                <h5 class="card-title">Revenue</h5>
                <?php 
                $rev = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_amount) as rev FROM orders")); 
                ?>
                <h3>₹<?php echo number_format($rev['rev'], 2); ?></h3>
                <i class="fas fa-indian-rupee-sign stat-ico"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card text-white bg-warning mb-3">
            <div class="card-body p-4">
                <h5 class="card-title">Food Items</h5>
                <h3><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM food_items")); ?></h3>
                <i class="fas fa-burger stat-ico"></i>
            </div>
        </div>
    </div>
</div>
<div class="mt-4 d-flex flex-wrap gap-2">
    <a href="manage_food.php" class="btn btn-outline-primary"><i class="fas fa-burger me-1"></i> Manage Food</a>
    <a href="manage_orders.php" class="btn btn-outline-success"><i class="fas fa-clipboard-list me-1"></i> Manage Orders</a>
</div>
<?php include '../includes/footer.php'; ?>