<?php
include 'includes/db_connect.php';
include 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $phone = $_POST['phone'];

    // Basic validation
    $check_email = "SELECT id FROM users WHERE email='$email'";
    if($conn->query($check_email)->num_rows > 0){
        $error = "Email already registered.";
    } else {
        $sql = "INSERT INTO users (name, email, password, role, phone) VALUES ('$name', '$email', '$password', '$role', '$phone')";
        
        if ($conn->query($sql) === TRUE) {
            $success = "Registration successful! You can now login.";
        } else {
            $error = "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}
?>

<div class="auth-form">
    <h2 style="text-align: center; margin-bottom: 30px;">Create Account</h2>
    
    <?php if($error): ?>
        <div style="background: rgba(236, 72, 153, 0.2); color: var(--secondary); padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <?php if($success): ?>
        <div style="background: rgba(16, 185, 129, 0.2); color: var(--success); padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
            <?php echo $success; ?> <a href="login.php" style="color: var(--primary); font-weight: bold;">Login here</a>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Account Type</label>
            <select name="role" class="form-control">
                <option value="user">User (Buyer/Tenant)</option>
                <option value="agent">Real Estate Agent</option>
            </select>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
    </form>
    
    <p style="text-align: center; margin-top: 20px; color: var(--text-muted); font-size: 0.9rem;">
        Already have an account? <a href="login.php" style="color: var(--primary);">Login</a>
    </p>
</div>

