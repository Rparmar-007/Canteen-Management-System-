<?php 
include '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// only admin can manage food (runs BEFORE any output)
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header("Location: ../login.php"); exit(); }

$food_error = '';

if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // 1. Check if  PENDING order or not
    $check_pending = mysqli_query($conn, "SELECT oi.id FROM order_items oi 
                                         JOIN orders o ON oi.order_id = o.id 
                                         WHERE oi.food_id = $id AND o.status = 'Pending'");
    
    if(mysqli_num_rows($check_pending) > 0) {
        // if pending give warning 
        echo "<script>alert('Error: Is item ka order abhi pending hai!'); window.location='manage_food.php';</script>";
    } else {
        // 2. status update no delete (soft delete)
        // no Foreign Key Error and  Record bwill save
        mysqli_query($conn, "UPDATE food_items SET status = 'deleted' WHERE id = $id");
        header("Location: manage_food.php?msg=hidden");
    }
    exit();
}

// Add Food Logic
if(isset($_POST['add_food'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price']);

    $image_original = basename($_FILES['image']['name'] ?? '');
    $ext = strtolower(pathinfo($image_original, PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'jfif'];

    if($name === '' || $price <= 0) {
        $food_error = 'Please enter a valid item name and price.';
    } elseif(!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $food_error = 'Image upload failed. Please choose an image and try again.';
    } elseif(!in_array($ext, $allowed_ext)) {
        $food_error = 'Only image files (jpg, png, gif, webp, avif) are allowed.';
    } else {
        $image = time() . "_" . preg_replace('/[^A-Za-z0-9._-]/', '_', $image_original); // short and unique name
        $temp_name = $_FILES['image']['tmp_name'];
        $target = "../uploads/" . $image;

        // Check if folder exist or no
        if (!is_dir('../uploads')) {
            mkdir('../uploads', 0777, true); // if folder not exists , create new
        }

        if(move_uploaded_file($temp_name, $target)) {
            $ins = mysqli_prepare($conn, "INSERT INTO food_items (name, description, price, image) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($ins, "ssds", $name, $description, $price, $image);
            mysqli_stmt_execute($ins);
            header("Location: manage_food.php?status=success");
            exit();
        } else {
            $food_error = "Error: Folder 'uploads' nahi mil raha ya permission nahi hai.";
        }
    }
}

include '../includes/header.php'; 

if($food_error !== '') {
    echo "<div class='alert alert-danger'>" . e($food_error) . "</div>";
}
if(isset($_GET['status']) && $_GET['status'] === 'success') {
    echo "<div class='alert alert-success'>Item added successfully.</div>";
}
if(isset($_GET['msg']) && $_GET['msg'] === 'hidden') {
    echo "<div class='alert alert-success'>Item removed from the menu.</div>";
}
?>

<div class="page-title"><span class="ico"><i class="fas fa-burger"></i></span><h2>Manage Food</h2></div>
<div class="admin-subnav">
    <a href="dashboard.php"><i class="fas fa-gauge-high me-1"></i> Dashboard</a>
    <a href="manage_food.php" class="active"><i class="fas fa-burger me-1"></i> Manage Food</a>
    <a href="manage_orders.php"><i class="fas fa-clipboard-list me-1"></i> Manage Orders</a>
</div>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h5><i class="fas fa-plus-circle me-2"></i>Add New Item</h5></div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3"><input type="text" name="name" class="form-control" placeholder="Item Name" required></div>
                    <div class="mb-3"><textarea name="description" class="form-control" placeholder="Description" rows="3"></textarea></div>
                    <div class="mb-3"><input type="number" step="0.01" name="price" class="form-control" placeholder="Price (₹)" required></div>
                    <div class="mb-3"><input type="file" name="image" class="form-control" required></div>
                    <button type="submit" name="add_food" class="btn btn-success w-100"><i class="fas fa-plus me-1"></i> Add Item</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="table-responsive shadow-sm">
        <table class="table table-hover">
            <thead><tr><th>Image</th><th>Name</th><th>Price</th><th>Action</th></tr></thead>
            <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM food_items WHERE status != 'deleted' ORDER BY id DESC");
                while($row = mysqli_fetch_assoc($res)):
                ?>
                <tr>
                    <td><img class="thumb" src="../uploads/<?php echo e($row['image']); ?>" width="50"></td>
                    <td><strong><?php echo e($row['name']); ?></strong></td>
                    <td>₹<?php echo $row['price']; ?></td>
                    <td><a href="manage_food.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')"><i class="fas fa-trash-can me-1"></i>Delete</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>