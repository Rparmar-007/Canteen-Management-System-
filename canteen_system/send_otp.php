<?php
session_start();

if (isset($_POST['get_otp'])) {
    $mobile = trim($_POST['mobile']);

    // only a valid 10 digit mobile number is accepted
    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        header("Location: login.php");
        exit();
    }
    
    // 1. 4-Digit Random OTP Generate 
    $otp = random_int(1000, 9999); 
    
    // 2. in Session save because verify_otp.php can check 
    $_SESSION['temp_otp'] = $otp; 
    $_SESSION['temp_mobile'] = $mobile;

    // 3. JavaScript Alert and Redirect 

    echo "<script>
        alert('MOCK SMS: Your OTP for Canteen Login is: " . $otp . "');
        window.location.href = 'verify_otp.php';
    </script>";
    exit(); 
} else {
    // if anybody can going this page without press button so redirect in login page
    header("Location: login.php");
    exit();
}
?>