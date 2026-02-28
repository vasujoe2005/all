<?php
require_once 'config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = cleanInput($_POST['name']);
    $email = cleanInput($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $error = "Email already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'student')");
            if ($stmt->execute([$name, $email, $hashed_password])) {
                $success = "Registration successful! <a href='index.php'>Login here</a>";
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<?php $pageTitle = "Register"; include 'includes/header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card glass-panel">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1>Create Account</h1>
            <p style="color: var(--text-muted);">Register as a new student</p>
        </div>

        <?php if($error): ?>
            <div style="background: rgba(220, 53, 69, 0.2); color: #ff6b6b; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid #ff6b6b;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div style="background: rgba(40, 167, 69, 0.2); color: #51cf66; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid #51cf66;">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="John Doe" required>
            </div>

            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="******" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="******" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
            
            <div style="margin-top: 1.5rem; text-align: center; font-size: 0.9rem;">
                <span style="color: var(--text-muted);">Already have an account?</span>
                <a href="index.php">Sign In</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
