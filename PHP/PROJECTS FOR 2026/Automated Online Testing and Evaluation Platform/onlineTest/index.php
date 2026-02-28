<?php
require_once 'config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = cleanInput($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Login Success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: modules/admin/dashboard.php");
            } else {
                header("Location: modules/student/dashboard.php");
            }
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<?php $pageTitle = "Login"; include 'includes/header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card glass-panel">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1>Welcome Back</h1>
            <p style="color: var(--text-muted);">Sign in to continue to your dashboard</p>
        </div>

        <?php if($error): ?>
            <div style="background: rgba(220, 53, 69, 0.2); color: #ff6b6b; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid #ff6b6b;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Sign In</button>
            
            <div style="margin-top: 1.5rem; text-align: center; font-size: 0.9rem;">
                <span style="color: var(--text-muted);">Don't have an account?</span>
                <a href="register.php">Create Student Account</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
