<?php
include 'includes/db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// 1.Receive Data using POST Method 
if(isset($_POST['add_to_cart'])) {
    // SECURITY CHECK
    if(!isset($_SESSION['user_id'])) { 
        // if in session mein user_id is missing, redirect on logic
        header("Location: login.php?error=please_login");
        exit();
    }

    // if already logged in run old login
    $id = intval($_POST['food_id']);
    $qty = max(1, intval($_POST['quantity']));   // quantity can never be 0 or negative

    if(isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $qty;
    } else {
        $_SESSION['cart'][$id] = $qty;
    }
    header("Location: cart.php");
    exit();
}

// 2. Remove logic 
if(isset($_GET['action']) && $_GET['action'] == "remove") {
    $id = intval($_GET['id']);
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}

// Remove items from cart that no longer exist / were deleted by admin
if(!empty($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $cart_id => $cart_qty) {
        $cart_res = mysqli_query($conn, "SELECT * FROM food_items WHERE id=" . intval($cart_id));
        $cart_row = mysqli_fetch_assoc($cart_res);
        if(!$cart_row || ($cart_row['status'] ?? '') === 'deleted') {
            unset($_SESSION['cart'][$cart_id]);
        }
    }
}
if(empty($_SESSION['cart'])) {
    unset($_SESSION['total_amount']);   // no stale total when cart is empty
}

// 3. Header include 
include 'includes/header.php';
?>

<div class="container mt-5">
    <div class="page-title"><span class="ico"><i class="fas fa-cart-shopping"></i></span><h2>Your Shopping Cart</h2></div>
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive cart-wrap">
            <table class="table table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>Item Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $grand_total = 0;
                    if(!empty($_SESSION['cart'])) {
                        foreach($_SESSION['cart'] as $id => $qty) {
                            $res = mysqli_query($conn, "SELECT * FROM food_items WHERE id=$id");
                            $product = mysqli_fetch_assoc($res);
                            $subtotal = $product['price'] * $qty;
                            $grand_total += $subtotal;
                            $_SESSION['total_amount'] = $grand_total; 
                            ?>
                            <tr>
                                <td><strong><?php echo e($product['name']); ?></strong></td>
                                <td>₹<?php echo $product['price']; ?></td>
                                <td><span class="badge bg-secondary">x <?php echo $qty; ?></span></td>
                                <td><strong>₹<?php echo $subtotal; ?></strong></td>
                                <td>
                                    <a href="cart.php?action=remove&id=<?php echo $id; ?>" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-can me-1"></i>Remove</a>
                                </td>
                            </tr>
                        <?php } ?>
                        <tr class="table-info cart-total-row">
                            <td colspan="3" align="right"><strong>Total Amount:</strong></td>
                            <td colspan="2"><strong>₹<?php echo $grand_total; ?></strong></td>
                        </tr>
                    <?php } else { ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fas fa-basket-shopping fa-3x text-muted mb-3 d-block"></i>
                                Your cart is empty. <a href="menu.php" class="fw-semibold">Go to Menu</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            </div>
            <div class="d-flex justify-content-between flex-wrap gap-2 p-4">
                <a href="menu.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Back to Menu</a>
                <?php if(!empty($_SESSION['cart'])) { 
                    $_SESSION['total_amount'] = $grand_total;
                    ?>
                    <a href="checkout.php" class="btn btn-success btn-lg">Checkout (₹<?php echo $grand_total; ?>) <i class="fas fa-arrow-right ms-1"></i></a>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>