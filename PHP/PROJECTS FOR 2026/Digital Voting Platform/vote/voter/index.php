<?php
require '../config/db.php';
require '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = sanitize($_POST['identifier']);
    $password = $_POST['password'];

    // 1. Check if Admin
    // Admins login with Username
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$identifier]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['role'] = 'admin';
        redirect('../admin/dashboard.php');
    }

    // 2. Check if Voter
    // Voters login with Email
    $stmt = $pdo->prepare("SELECT * FROM voters WHERE email = ?");
    $stmt->execute([$identifier]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Generate OTP
        $otp = generateOTP();
        $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));
        
        $update = $pdo->prepare("UPDATE voters SET otp = ?, otp_expiry = ? WHERE id = ?");
        $update->execute([$otp, $expiry, $user['id']]);

        setFlash("OTP sent to your email. (For Demo: Your OTP is $otp)");
        
        $_SESSION['temp_user_id'] = $user['id'];
        redirect('verify_otp.php');
    } 
    
    // If neither matched
    setFlash("Invalid credentials.", "error");
}

require '../includes/header.php';
?>

<div class="container" style="padding: 80px 0;">
    <div class="glass-card" style="max-width: 500px; margin: 0 auto;">
        <h2 style="text-align: center; margin-bottom: 30px;">System Login</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label>Email</label>                
                <input type="text" name="identifier" class="form-control" required >
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
        </form>
        <p style="text-align: center; margin-top: 20px;">
            Not a registered voter? <a href="register.php" style="color: var(--accent-color);">Register here</a>
        </p>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
