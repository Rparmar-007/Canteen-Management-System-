<?php

// Include database and header

include 'includes/db.php';

include 'includes/header.php';

?>



<section class="hero-section">

    <div class="container py-lg-4">

        <span class="hero-badge"><span class="dot"></span> Order online &middot; Skip the queue</span>

        <h1 class="fw-bold">Welcome to the <span class="grad">College Canteen</span></h1>

        <p class="lead-text">Delicious food, affordable prices, and zero waiting time in queues. Order online and pick up when it's ready!</p>

       

        <?php if(isset($_SESSION['user_id'])): ?>

            <a href="menu.php" class="btn btn-warning btn-lg" type="button">Browse Menu & Order 🍔</a>

        <?php else: ?>

            <a href="login.php" class="btn btn-primary btn-lg" type="button">Login to Order</a>

            <a href="register.php" class="btn btn-outline-light btn-lg ms-2" type="button">Sign Up</a>

        <?php endif; ?>

        <div class="hero-chips">
            <span><i class="fas fa-bolt"></i> No waiting</span>
            <span><i class="fas fa-leaf"></i> Fresh daily</span>
            <span><i class="fas fa-mobile-screen"></i> Easy online pay</span>
        </div>

    </div>

</section>



<div class="section-title reveal">
    <span class="eyebrow">Why us</span>
    <h2>Everything a hungry student needs</h2>
</div>

<div class="row g-4 align-items-md-stretch">

    <div class="col-md-4 reveal">

        <div class="feature-card f1">

            <div class="feature-icon"><i class="fas fa-utensils"></i></div>

            <h2>Fresh Food</h2>

            <p>We use fresh ingredients daily to ensure you get the healthiest and tastiest meals on campus.</p>

        </div>

    </div>

    <div class="col-md-4 reveal">

        <div class="feature-card f2">

            <div class="feature-icon"><i class="fas fa-clock"></i></div>

            <h2>Fast Service</h2>

            <p>Skip the long queues! Order from your class and pick up your food when the status says "Completed".</p>

        </div>

    </div>

    <div class="col-md-4 reveal">

        <div class="feature-card f3">

            <div class="feature-icon"><i class="fas fa-wallet"></i></div>

            <h2>Affordable</h2>

            <p>Student-friendly prices with a variety of combos and daily specials designed for your pocket.</p>

        </div>

    </div>

</div>



<div class="section-title reveal">
    <span class="eyebrow">How it works</span>
    <h2>Four easy steps</h2>
</div>

<div class="steps reveal">
    <div class="step"><i class="fas fa-book-open"></i><h6>Browse Menu</h6><p>Pick what you feel like eating</p></div>
    <div class="step"><i class="fas fa-cart-plus"></i><h6>Add to Cart</h6><p>Choose quantity and checkout</p></div>
    <div class="step"><i class="fas fa-credit-card"></i><h6>Pay Online</h6><p>Quick and secure payment</p></div>
    <div class="step"><i class="fas fa-bag-shopping"></i><h6>Pick Up</h6><p>Collect when it's ready</p></div>
</div>



<div class="section-title reveal">
    <span class="eyebrow">Today's picks</span>
    <h2>Popular Today</h2>
</div>

<div class="row g-4">

    <?php

    // Fetch 3 random food items to display

    $sql = "SELECT * FROM food_items WHERE status != 'deleted' ORDER BY RAND() LIMIT 3";

$result = mysqli_query($conn, $sql);

   

    if(mysqli_num_rows($result) > 0):

        while($row = mysqli_fetch_assoc($result)):

    ?>

    <div class="col-md-4 reveal">

        <div class="card food-card shadow-sm">

            <?php $img_src = !empty($row['image']) ? "uploads/".$row['image'] : "https://via.placeholder.com/300x200"; ?>

            <div class="food-img-wrap">

                <span class="price-tag"><?php echo $row['price']; ?></span>

                <img src="<?php echo e($img_src); ?>" class="card-img-top" alt="<?php echo e($row['name']); ?>" style="height: 220px; object-fit: cover;" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27300%27 height=%27200%27%3E%3Crect width=%27100%25%27 height=%27100%25%27 fill=%27%23fff0e8%27/%3E%3Ctext x=%2750%25%27 y=%2755%25%27 font-size=%2760%27 text-anchor=%27middle%27%3E%F0%9F%8D%BD%3C/text%3E%3C/svg%3E';">

            </div>

            <div class="card-body">

                <h5 class="card-title"><?php echo e($row['name']); ?></h5>

                <p class="card-text text-muted"><?php echo e(substr((string)$row['description'], 0, 60)); ?>...</p>

                <div class="d-flex justify-content-between align-items-center">

                    <span class="price-badge">₹<?php echo $row['price']; ?></span>

                    <a href="menu.php" class="btn btn-sm btn-outline-primary">View Menu <i class="fas fa-arrow-right ms-1"></i></a>

                </div>

            </div>

        </div>

    </div>

    <?php

        endwhile;

    else:

        echo "<p class='text-muted'>No items available yet.</p>";

    endif;

    ?>

</div>



<div class="cta-banner reveal">
    <h3>Hungry already? 🍕</h3>
    <p>Check today's full menu and place your order in under a minute.</p>
    <a href="menu.php" class="btn btn-warning btn-lg">See Full Menu</a>
</div>



<?php include 'includes/footer.php'; ?>
