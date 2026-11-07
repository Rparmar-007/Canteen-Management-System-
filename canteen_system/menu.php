<?php include 'includes/db.php'; include 'includes/header.php'; ?>

<div class="menu-hero">
    <h2>Our Menu</h2>
    <p>Freshly made, served hot. Pick your favourites and add them to the cart.</p>
    <div class="search-box">
        <i class="fas fa-magnifying-glass"></i>
        <input type="text" id="menuSearch" class="form-control" placeholder="Search for burger, pizza, coffee..." autocomplete="off">
    </div>
</div>

<div class="row g-4">
    <?php
    // USING THIS NEW FOOD SHOW ALWAYS ON TOP
    $sql = "SELECT * FROM food_items WHERE status != 'deleted' ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($result)):
    ?>
    <div class="col-sm-6 col-lg-4 col-xl-3 food-col">
        <div class="card food-card shadow-sm h-100">
            <div class="food-img-wrap">
                <span class="price-tag"><?php echo $row['price']; ?></span>
                <img src="uploads/<?php echo e($row['image']); ?>" class="card-img-top" alt="Food Image" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27300%27 height=%27200%27%3E%3Crect width=%27100%25%27 height=%27100%25%27 fill=%27%23fff0e8%27/%3E%3Ctext x=%2750%25%27 y=%2755%25%27 font-size=%2760%27 text-anchor=%27middle%27%3E%F0%9F%8D%BD%3C/text%3E%3C/svg%3E';">
            </div>
            <div class="card-body">
                <h5 class="card-title"><?php echo e($row['name']); ?></h5>
                <p class="card-text text-muted"><?php echo e($row['description']); ?></p>
                <h6 class="price-badge mb-3">₹<?php echo $row['price']; ?></h6>
                <form action="cart.php" method="POST">
                    <input type="hidden" name="food_id" value="<?php echo $row['id']; ?>">
                    <div class="qty-group mb-2">
                        <button type="button" data-qty="-1" aria-label="Decrease">&minus;</button>
                        <input type="number" name="quantity" value="1" min="1" class="form-control">
                        <button type="button" data-qty="1" aria-label="Increase">+</button>
                    </div>
                    <button type="submit" name="add_to_cart" class="btn btn-warning w-100"><i class="fas fa-cart-plus me-1"></i> Add to Cart</button>
                </form>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<div id="noResults" class="no-results">
    <i class="fas fa-bowl-food fa-3x mb-3"></i>
    <h5>No matching items found</h5>
    <p>Try a different name.</p>
</div>

<?php include 'includes/footer.php'; ?>
