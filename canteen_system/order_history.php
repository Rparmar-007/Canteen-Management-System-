<?php 
include 'includes/db.php'; 
include 'includes/header.php'; 

// 1. Security Check: Redirect if not logged in
if(!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="page-title mb-0"><span class="ico"><i class="fas fa-receipt"></i></span><h2>My Order History</h2></div>
        <a href="menu.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i> New Order</a>
    </div>

    <?php
    // Fetch Orders using Prepared Statement 
    $sql = "SELECT id, order_date, total_amount, status FROM orders WHERE user_id = ? ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $sql);
    
    //"?"==$user_id 
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0):
    ?>
        <div class="table-responsive shadow-sm">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Items Ordered</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($order = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo date('d M Y, h:i A', strtotime($order['order_date'])); ?></td>
                            <td>
                                <ul class="list-unstyled mb-0">
                                    <?php
                                    $order_id = $order['id'];
                                    
                                    // FOR Items fetch 
                                    $item_sql = "SELECT oi.quantity, f.name 
                                                 FROM order_items oi 
                                                 JOIN food_items f ON oi.food_id = f.id 
                                                 WHERE oi.order_id = $order_id";
                                    
                                    $item_res = mysqli_query($conn, $item_sql);
                                    
                                    if(mysqli_num_rows($item_res) > 0) {
                                        while($item = mysqli_fetch_assoc($item_res)) {
                                            echo "<li><small>• " . htmlspecialchars($item['name']) . " x <strong>" . $item['quantity'] . "</strong></small></li>";
                                        }
                                    } else {
                                        echo "<li><small class='text-muted'>No items found</small></li>";
                                    }
                                    ?>
                                </ul>
                            </td>
                            <td><strong>₹<?php echo number_format($order['total_amount'], 2); ?></strong></td>
                            <td>
                                <?php 
                                $status = $order['status'] ?? 'Success'; 
                                $badgeClass = 'bg-secondary';
                                
                                if($status == 'Pending') $badgeClass = 'bg-warning text-dark';
                                elseif($status == 'Preparing') $badgeClass = 'bg-info text-white';
                                elseif($status == 'Completed' || $status == 'Success') $badgeClass = 'bg-success';
                                elseif($status == 'Cancelled') $badgeClass = 'bg-danger';
                                ?>
                                <span class="badge <?php echo $badgeClass; ?> p-2"><?php echo e($status); ?></span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    <?php else: ?>
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="fas fa-shopping-basket fa-4x text-muted"></i>
            </div>
            <h4 class="text-muted">No orders found!</h4>
            <p>Looks like you haven't ordered anything yet.</p>
            <a href="menu.php" class="btn btn-warning mt-3">Order Something Delicious</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>