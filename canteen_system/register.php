<?php include 'includes/db.php'; include 'includes/header.php'; ?>

<?php
if(isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if(!preg_match('/^[0-9]{10}$/', $phone)) {
        echo "<div class='alert alert-danger'>Please enter a valid 10 digit mobile number.</div>";
    } else {
        $sql = "INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $phone, $pass);

        try {
            if(mysqli_stmt_execute($stmt)) {
                echo "<div class='alert alert-success'>Registration successful! <a href='login.php'>Login here</a></div>";
            } else {
                echo "<div class='alert alert-danger'>Registration failed. Please try again.</div>";
            }
        } catch (mysqli_sql_exception $ex) {
            if((int)$ex->getCode() === 1062) {
                echo "<div class='alert alert-danger'>This email is already registered. <a href='login.php'>Login here</a></div>";
            } else {
                echo "<div class='alert alert-danger'>Registration failed. Please try again.</div>";
            }
        }
    }
}
?>

<div class="auth-wrap">
<div class="row justify-content-center w-100 mx-0">
    <div class="col-md-7 col-lg-6">
        <div class="card auth-card">
            <div class="card-header bg-primary text-white">
                <div class="auth-icon"><i class="fas fa-user-plus"></i></div>
                <h4>Create Account</h4>
                <small class="opacity-75">Join the canteen in a few seconds</small>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3"><label>Full Name</label>
                        <div class="input-group"><span class="input-group-text"><i class="fas fa-user"></i></span><input type="text" name="name" class="form-control" placeholder="Your full name" required></div></div>
                    <div class="mb-3"><label>Email</label>
                        <div class="input-group"><span class="input-group-text"><i class="fas fa-envelope"></i></span><input type="email" name="email" class="form-control" placeholder="you@college.com" required></div></div>
                    <div class="mb-3"><label>Phone</label>
                        <div class="input-group"><span class="input-group-text"><i class="fas fa-phone"></i></span><input type="text" name="phone" class="form-control" placeholder="10 digit mobile number" required pattern="[0-9]{10}" maxlength="10"></div></div>
                    <div class="mb-4"><label>Password</label>
                        <div class="input-group"><span class="input-group-text"><i class="fas fa-lock"></i></span><input type="password" name="password" class="form-control" placeholder="Create a password" required></div></div>
                    <button type="submit" name="register" class="btn btn-primary w-100 btn-lg">Sign Up</button>
                    <div class="mt-3 text-center">
                    <p class="mb-0">Already have an account? <a href="login.php" class="fw-semibold">Sign in Here</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
<?php include 'includes/footer.php'; ?>