<?php
session_start();
include 'includes/db.php';
include_once 'includes/functions.php';

// 1. Login Check
if(!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first!'); window.location.href='login.php';</script>";
    exit();
}
$user_id = intval($_SESSION['user_id']); 

// 2. Cart + Total Amount Check (total is calculated again from database prices)
$final_total = cart_total($conn);
if(empty($_SESSION['cart']) || $final_total <= 0) {
    echo "<script>alert('Session expired or cart empty!'); window.location.href='cart.php';</script>";
    exit();
}

// 3. Payment method / status
$method = (($_SESSION['checkout_method'] ?? 'Online') === 'COD') ? 'COD' : 'Online';
$address = substr(trim($_SESSION['checkout_address'] ?? ''), 0, 500);

if($method === 'Online') {
    // Online order is accepted only after the customer reached the payment page
    // and Razorpay returned a payment id (pay_xxxxx)
    $txn = $_GET['txn'] ?? '';
    if(empty($_SESSION['payment_started']) || !preg_match('/^pay_[A-Za-z0-9]+$/', $txn)) {
        echo "<script>alert('Payment not completed. Please try again.'); window.location.href='cart.php';</script>";
        exit();
    }
    $status = 'Success';
} else {
    // Cash on Delivery: customer pays at pickup
    $txn = 'N/A';
    $status = 'Pending';
}

// 4. Order INSERT (only columns that exist in your database are used)
$cols  = ['user_id', 'total_amount'];
$types = 'id';
$vals  = [$user_id, $final_total];
$optional = [
    'payment_method' => $method,
    'payment_status' => $status,
    'transaction_id' => $txn,
    'address'        => $address
];
foreach($optional as $col => $val) {
    if(!column_exists($conn, 'orders', $col)) { continue; }

    // if payment_status is an ENUM that does not know this value, skip it instead of failing the order
    if($col === 'payment_status') {
        $col_info = mysqli_fetch_assoc(mysqli_query($conn, "SHOW COLUMNS FROM orders LIKE 'payment_status'"));
        if($col_info && stripos($col_info['Type'], 'enum(') === 0 && stripos($col_info['Type'], "'" . $val . "'") === false) {
            continue;
        }
    }

    $cols[]  = $col;
    $types  .= 's';
    $vals[]  = $val;
}
$sql = "INSERT INTO orders (" . implode(', ', $cols) . ") VALUES (" . implode(', ', array_fill(0, count($cols), '?')) . ")";

$has_subtotal = column_exists($conn, 'order_items', 'subtotal');

mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, $types, ...$vals);
    if(!mysqli_stmt_execute($stmt)) {
        throw new Exception(mysqli_stmt_error($stmt));
    }
    $last_id = mysqli_insert_id($conn);

    // 5. Order items INSERT
    if($has_subtotal) {
        $item_stmt = mysqli_prepare($conn, "INSERT INTO order_items (order_id, food_id, quantity, subtotal) VALUES (?, ?, ?, ?)");
    } else {
        $item_stmt = mysqli_prepare($conn, "INSERT INTO order_items (order_id, food_id, quantity) VALUES (?, ?, ?)");
    }

    foreach ($_SESSION['cart'] as $food_id => $item) {
        $food_id = intval($food_id);
        $qty = max(1, intval(is_array($item) ? $item['quantity'] : $item));

        $price_res = mysqli_query($conn, "SELECT * FROM food_items WHERE id=$food_id");
        $food = mysqli_fetch_assoc($price_res);
        if(!$food || ($food['status'] ?? '') === 'deleted') { continue; }
        $subtotal = $food['price'] * $qty;

        if($has_subtotal) {
            mysqli_stmt_bind_param($item_stmt, "iiid", $last_id, $food_id, $qty, $subtotal);
        } else {
            mysqli_stmt_bind_param($item_stmt, "iii", $last_id, $food_id, $qty);
        }
        if(!mysqli_stmt_execute($item_stmt)) {
            throw new Exception(mysqli_stmt_error($item_stmt));
        }
    }

    mysqli_commit($conn);
} catch (Throwable $ex) {
    mysqli_rollback($conn);
    error_log("Order failed: " . $ex->getMessage());
    echo "<script>alert('Sorry, order could not be placed. Please try again.'); window.location.href='cart.php';</script>";
    exit();
}

// 6. Cleanup and Redirect
unset($_SESSION['cart']);
unset($_SESSION['total_amount']);
unset($_SESSION['payment_started']);
unset($_SESSION['checkout_method']);
unset($_SESSION['checkout_address']);

header("Location: order_success.php?id=" . $last_id);
exit();
?>