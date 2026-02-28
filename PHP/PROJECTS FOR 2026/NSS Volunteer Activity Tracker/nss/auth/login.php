<?php
require_once '../includes/db.php';
include '../includes/header.php';

$role = isset($_GET['role']) ? $_GET['role'] : 'volunteer';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role']; // Trust param for flow but verify in db

    $sql = "SELECT * FROM users WHERE email = '$email' AND role = '$role'";
    $result = $conn->query($sql);

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../volunteer/dashboard.php");
            }
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User not found with that email and role.";
    }
}
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <h2><?php echo ucfirst($role); ?> Login</h2>
        
        <?php if ($error): ?>
            <div style="background: #ffebee; color: red; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="role" value="<?php echo htmlspecialchars($role); ?>">
            
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-block">Login</button>
        </form>

        <?php if ($role === 'volunteer'): ?>
            <div class="form-footer">
                Don't have an account? <a href="register.php">Register here</a>
            </div>
        <?php endif; ?>
        
        <div class="form-footer">
            <a href="../role_select.php">← Back to Role Selection</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
