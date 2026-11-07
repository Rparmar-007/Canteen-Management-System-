<?php

// 1. Function to clean user input (Prevent XSS & SQL Injection basics)
function clean_input($data) {
    $data = trim($data);                 // Remove extra spaces
    $data = stripslashes($data);         // Remove backslashes
    $data = htmlspecialchars($data);     // Convert special chars to HTML entities
    return $data;
}

// 2. Function to check if user is logged in
// Usage: Place check_login(); at the top of restricted pages
function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

// 3. Function to check if user is Admin
// Usage: Place check_admin(); at the top of admin pages
function check_admin() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: ../index.php"); // Redirect non-admins to home
        exit();
    }
}

// 4. Function to display Flash Messages (Success/Error alerts)
// Usage: set_message("Login Successful", "success");
function set_message($message, $type = "success") {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
}

// 5. Function to show the message (Call this in your HTML where you want the alert)
function display_message() {
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_type'];
        $msg = $_SESSION['flash_message'];
        
        // Bootstrap Alert HTML
        echo "<div class='alert alert-$type alert-dismissible fade show' role='alert'>
                $msg
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
              
        // Clear message after showing
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
    }
}

// 6. Function to format currency
function format_currency($amount) {
    return "$" . number_format($amount, 2);
}

// 7. Get Cart Count (for the Navbar badge)
function get_cart_count() {
    if (isset($_SESSION['cart'])) {
        return count($_SESSION['cart']);
    }
    return 0;
}


// 8. Safe output helper (prevents XSS when printing database / user values)
if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

// 9. Cart total calculated from the real prices in the database
function cart_total($conn) {
    $total = 0;
    if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $fid => $qty) {
            $fid = intval($fid);
            $qty = max(1, intval($qty));
            $res = mysqli_query($conn, "SELECT * FROM food_items WHERE id=$fid");
            $row = $res ? mysqli_fetch_assoc($res) : null;
            if ($row && ($row['status'] ?? '') !== 'deleted') {
                $total += $row['price'] * $qty;
            }
        }
    }
    return $total;
}

// 10. Check if a column exists in a table (so code works with old and new database)
function column_exists($conn, $table, $column) {
    $table = preg_replace('/[^A-Za-z0-9_]/', '', $table);
    $column = mysqli_real_escape_string($conn, $column);
    $res = mysqli_query($conn, "SHOW COLUMNS FROM `$table` LIKE '$column'");
    return ($res && mysqli_num_rows($res) > 0);
}

?>