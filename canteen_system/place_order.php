<?php
include 'includes/db.php';
session_start();

if(!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    header("Location: menu.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'];
$total = 0;

// Calculate Total First
foreach($cart as $fid => $qty) {
    $res = mysqli_query($conn, "SELECT price FROM food_items WHERE id=$fid");
    $row = mysqli_fetch_assoc($res);
    $total += $row['price'] * $qty;
}

// 1. Create Order
$sql = "INSERT INTO orders (user_id, total_amount) VALUES (?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "id", $user_id, $total);
mysqli_stmt_execute($stmt);
$order_id = mysqli_insert_id($conn);

// 2. Insert Order Items
$sql_item = "INSERT INTO order_items (order_id, food_id, quantity, subtotal) VALUES (?, ?, ?, ?)";
$stmt_item = mysqli_prepare($conn, $sql_item);

foreach($cart as $fid => $qty) {
    $res = mysqli_query($conn, "SELECT price FROM food_items WHERE id=$fid");
    $row = mysqli_fetch_assoc($res);
    $subtotal = $row['price'] * $qty;
    
    mysqli_stmt_bind_param($stmt_item, "iiid", $order_id, $fid, $qty, $subtotal);
    mysqli_stmt_execute($stmt_item);
}

// 3. Clear Cart
unset($_SESSION['cart']);
header("Location: order_success.php?id=$order_id");
?>