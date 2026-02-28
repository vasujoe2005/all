<?php
require '../config/db.php';
require '../includes/functions.php';

if (!isset($_SESSION['temp_user_id'])) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entered_otp = sanitize($_POST['otp']);
    $user_id = $_SESSION['temp_user_id'];

    $stmt = $pdo->prepare("SELECT * FROM voters WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    if ($user) {
        if ($user['otp'] == $entered_otp && strtotime($user['otp_expiry']) > time()) {
            // Success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            unset($_SESSION['temp_user_id']);
            
            // Clear OTP
            $pdo->prepare("UPDATE voters SET otp = NULL, otp_expiry = NULL, is_verified = 1 WHERE id = ?")->execute([$user_id]);
            
            setFlash("Welcome, " . $user['full_name']);
            redirect('dashboard.php');
        } else {
            setFlash("Invalid or Expired OTP.", "error");
        }
    }
}

require '../includes/header.php';
?>

<div class="container" style="padding: 80px 0;">
    <div class="glass-card" style="max-width: 400px; margin: 0 auto; text-align: center;">
        <h2 style="margin-bottom: 20px;">Two-Factor Authentication</h2>
        <p style="margin-bottom: 30px; color: var(--text-muted);">Please enter the code sent to your email.</p>
        
        <form action="" method="POST">
            <div class="form-group">
                <input type="text" name="otp" class="form-control" placeholder="Enter 6-digit Code" maxlength="6" style="text-align: center; letter-spacing: 5px; font-size: 1.5rem;" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Verify Identity</button>
        </form>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
