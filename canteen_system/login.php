<?php 
include 'includes/db.php'; 
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$login_error = '';

// Login Logic (runs BEFORE any HTML output so the redirect always works)
if(isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    $sql = "SELECT id, name, password, role FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if($row = mysqli_fetch_assoc($result)) {
        if(password_verify($pass, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role'];
            
            // Redirect Logic
            if($row['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: menu.php");
            }
            exit();
        } else {
            $login_error = 'Invalid Password';
        }
    } else {
        $login_error = 'Email not found';
    }
}

include 'includes/header.php'; 

if($login_error !== '') {
    echo "<div class='alert alert-danger'>" . $login_error . "</div>";
}
?>

<div class="auth-wrap">
    <div class="row justify-content-center w-100 mx-0">
        <div class="col-md-6 col-lg-5">
            <div class="card auth-card">
                <div class="card-header bg-success text-white">
                    <div class="auth-icon"><i class="fas fa-right-to-bracket"></i></div>
                    <h4>Welcome Back</h4>
                    <small class="opacity-75">Login to order your food</small>
                </div>
                <div class="card-body">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label>Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="you@college.com" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                            </div>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100 btn-lg">Login</button>
                    </form>
                    
                    <div class="divider-or">OR</div>

                    <form action="send_otp.php" method="POST">
                        <label>Login with mobile OTP</label>
                        <div class="input-group mb-2">
                            <input type="text" name="mobile" class="form-control" placeholder="Enter Mobile Number" required pattern="[0-9]{10}">
                            <button type="submit" name="get_otp" class="btn btn-info">Get OTP</button>
                        </div>
                    </form>

                    <p class="text-center mt-4 mb-0">New? <a href="register.php" class="fw-semibold">Register Here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>