<?php 
session_start();
include 'includes/db.php';

//if otp is not in session so redirect on login page
if(!isset($_SESSION['temp_otp'])) {
    header("Location: login.php");
    exit();
}

if(isset($_POST['verify'])) {
    $user_otp = $_POST['otp'];
    if($user_otp == $_SESSION['temp_otp']) {

        // OTP is one-time use
        unset($_SESSION['temp_otp']);

        // Login as the registered customer who owns this mobile number
        // (admin accounts can only login with email + password)
        $mobile = $_SESSION['temp_mobile'] ?? '';
        $stmt = mysqli_prepare($conn, "SELECT id, name, role FROM users WHERE phone = ? AND role != 'admin' LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $mobile);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $found_user = mysqli_fetch_assoc($res);

        if($found_user) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $found_user['id']; 
            $_SESSION['name'] = $found_user['name'];
            $_SESSION['user_name'] = $found_user['name'];
            $_SESSION['role'] = $found_user['role'];

            echo "<script>alert('Login Successful!'); window.location.href='menu.php';</script>";
        } else {
            unset($_SESSION['temp_mobile']);
            echo "<script>alert('This mobile number is not registered. Please register first.'); window.location.href='register.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Invalid OTP! Try again.');</script>";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="auth-wrap">
    <div class="row justify-content-center w-100 mx-0">
        <div class="col-md-6 col-lg-4">
            <div class="card auth-card">
                <div class="card-body text-center">
                    <div class="auth-icon" style="margin-top:.4rem;"><i class="fas fa-shield-halved"></i></div>
                    <h4>OTP Verification</h4>
                    <p class="text-muted">Enter the 4-digit code sent to <br> <strong><?php echo e($_SESSION['temp_mobile']); ?></strong></p>
                    
                    <form method="POST">
                        <input type="number" name="otp" class="form-control otp-input mb-3 text-center" placeholder="0000" required>
                        <button type="submit" name="verify" class="btn btn-success w-100 btn-lg">Verify & Login</button>
                    </form>
                    
                    <a href="login.php" class="d-block mt-3 small text-secondary"><i class="fas fa-arrow-left me-1"></i> Back to Login</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>