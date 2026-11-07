<?php 
include 'includes/db.php'; 
include_once 'includes/functions.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// must be logged in
if(!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

// total is always calculated from the real prices in the database
$checkout_total = cart_total($conn);
if($checkout_total <= 0) {
    header("Location: cart.php");
    exit();
}
$_SESSION['total_amount'] = $checkout_total;

include 'includes/header.php'; 
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 col-lg-7 mx-auto">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4><i class="fas fa-bag-shopping me-2"></i>Checkout - Order Details</h4>
                </div>
                <div class="card-body">
                    <form action="payment_gateway.php" method="POST">
                        <div class="form-group mb-3">
                            <label><i class="fas fa-location-dot me-1 text-primary"></i> Delivery Address / Table Number</label>
                            <textarea name="address" class="form-control" rows="3" required placeholder="Enter your table number or area..."></textarea>
                        </div>
                        <div class="form-group mb-4">
                            <label><i class="fas fa-wallet me-1 text-primary"></i> Payment Method</label>
                            <select name="payment_method" class="form-select" required id="p_method">
                                <option value="COD">Cash on Delivery (COD)</option>
                                <option value="Online">Online Payment (UPI/Card)</option>
                            </select>
                        </div>
                        <div class="alert alert-info">
    <strong>Total Amount: </strong> ₹<?php echo $checkout_total; ?>
</div>
                        <button type="submit" class="btn btn-success btn-lg w-100">Confirm Order <i class="fas fa-check ms-1"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>