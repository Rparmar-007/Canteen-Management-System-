<?php
session_start();
include 'includes/db.php';
include_once 'includes/functions.php';

// check if config_api file exists
if(file_exists('config_api.php')) {
    include 'config_api.php';
} else {
       die("Error: API Configuration missing. Please create config_api.php");
}

// must be logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Save what the customer chose on checkout.php (address + payment method)
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['checkout_address'] = trim($_POST['address'] ?? '');
    $_SESSION['checkout_method'] = (($_POST['payment_method'] ?? '') === 'COD') ? 'COD' : 'Online';
}

// Amount is calculated from the cart, not trusted from the browser
$amount = cart_total($conn);
if($amount <= 0) {
    header("Location: cart.php");
    exit();
}
$_SESSION['total_amount'] = $amount;

// Cash on Delivery: no online payment needed, place the order directly
if(($_SESSION['checkout_method'] ?? 'Online') === 'COD') {
    header("Location: process_order.php");
    exit();
}

// Online payment: mark that the customer really came to the payment page
$_SESSION['payment_started'] = true;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Gateway - Razorpay</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="pay-body">
<div class="container text-center">
    <div class="card pay-card mx-auto" style="max-width: 460px;">
        <div class="lock"><i class="fas fa-lock"></i></div>
        <h2 class="mb-1">Complete Your Payment</h2>
        <p class="text-muted mb-3">Secure checkout powered by Razorpay</p>
        <div class="text-muted small">Total Amount</div>
        <div class="pay-amount mb-3">₹<?php echo $amount; ?></div>
        <div id="payment-status">
            <p class="text-muted">Please click the button below to pay via UPI/QR or Cards.</p>
            <button id="rzp-button1" class="btn btn-success btn-lg w-100"><i class="fas fa-shield-halved me-1"></i> Pay with Razorpay</button>
            <a href="cart.php" class="d-block mt-3 small text-secondary"><i class="fas fa-arrow-left me-1"></i> Back to cart</a>
        </div>
    </div>
</div>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
var options = {
    "key": "<?php echo RAZORPAY_KEY; ?>",
    "amount": "<?php echo $amount * 100; ?>", 
    "currency": "INR",
    "name": "collage Canteen", 
    "description": "Canteen Food Order",
    "image": "https://cdn-icons-png.flaticon.com/512/2413/2413004.png", 
    "handler": function (response){
   
    alert("Payment Successful! ID: " + response.razorpay_payment_id);
    console.log("Success Response:", response);
    
    // Redirect 
    window.location.href = "process_order.php?method=Online&status=Success&txn=" + response.razorpay_payment_id;
    },
    "prefill": {
        "name": "Customer Name",
        "email": "customer@example.com",
        "contact": "9999999999"
    },
    "theme": {
        "color": "#198754" 
    }
};

var rzp1 = new Razorpay(options);

document.getElementById('rzp-button1').onclick = function(e){
    rzp1.open();
    e.preventDefault();
}
</script>

</body>
</html>