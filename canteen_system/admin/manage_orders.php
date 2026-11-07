<?php 
include '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// admin check runs BEFORE any output
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header("Location: ../login.php"); exit(); }

// Update Status (only valid statuses, prepared statement)
if(isset($_POST['update_status'])) {
    $oid = intval($_POST['order_id']);
    $status = $_POST['status'] ?? '';
    $allowed_status = ['Pending', 'Preparing', 'Completed', 'Cancelled'];
    if(in_array($status, $allowed_status, true)) {
        $upd = mysqli_prepare($conn, "UPDATE orders SET status=? WHERE id=?");
        mysqli_stmt_bind_param($upd, "si", $status, $oid);
        mysqli_stmt_execute($upd);
    }
    // redirect so refreshing the page does not re-submit the form
    header("Location: manage_orders.php");
    exit();
}

include '../includes/header.php';
?>
<div class="page-title"><span class="ico"><i class="fas fa-clipboard-list"></i></span><h2>Manage Orders</h2></div>
<div class="admin-subnav">
    <a href="dashboard.php"><i class="fas fa-gauge-high me-1"></i> Dashboard</a>
    <a href="manage_food.php"><i class="fas fa-burger me-1"></i> Manage Food</a>
    <a href="manage_orders.php" class="active"><i class="fas fa-clipboard-list me-1"></i> Manage Orders</a>
</div>
<div class="table-responsive shadow-sm">
<table class="table table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Total</th>
            <th>Items</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT orders.*, users.name as username FROM orders JOIN users ON orders.user_id = users.id ORDER BY order_date DESC";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)):
            // Get items for this order
            $oid = $row['id'];
            $items_res = mysqli_query($conn, "SELECT food_items.name, order_items.quantity FROM order_items JOIN food_items ON order_items.food_id = food_items.id WHERE order_id = $oid");
            $items_str = "";
            while($item = mysqli_fetch_assoc($items_res)) {
                $items_str .= $item['name'] . " (" . $item['quantity'] . "), ";
            }
        ?>
        <tr>
            <td><strong>#<?php echo $row['id']; ?></strong></td>
            <td>
                <?php echo e($row['username']); ?>
                <?php if(!empty($row['address'])): ?><br><small class="text-muted"><i class="fas fa-location-dot"></i> <?php echo e($row['address']); ?></small><?php endif; ?>
            </td>
            <td><strong>₹<?php echo $row['total_amount']; ?></strong>
                <?php if(!empty($row['payment_method'])): ?><br><small class="text-muted"><?php echo e($row['payment_method']); ?><?php echo !empty($row['payment_status']) ? ' · ' . e($row['payment_status']) : ''; ?></small><?php endif; ?>
            </td>
            <td><small class="text-muted"><?php echo e($items_str); ?></small></td>
            <td>
                <span class="badge bg-<?php echo ($row['status']=='Completed'?'success': ($row['status']=='Pending'?'danger': ($row['status']=='Cancelled'?'secondary':'warning'))); ?>">
                    <?php echo e($row['status']); ?>
                </span>
            </td>
            <td>
                <form method="POST" class="d-flex">
                    <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                    <select name="status" class="form-select form-select-sm me-2">
                        <option value="Pending" <?php echo ($row['status']=='Pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="Preparing" <?php echo ($row['status']=='Preparing') ? 'selected' : ''; ?>>Preparing</option>
                        <option value="Completed" <?php echo ($row['status']=='Completed') ? 'selected' : ''; ?>>Completed</option>
                        <option value="Cancelled" <?php echo ($row['status']=='Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                    <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</div>
<?php include '../includes/footer.php'; ?>