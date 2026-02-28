<?php
require_once 'includes/db_connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if email exists
        $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
        if ($check->num_rows > 0) {
            $error = "Email already registered.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$hashed', '$role')";
            
            if ($conn->query($sql)) {
                $user_id = $conn->insert_id;
                // If candidate, create empty profile
                if ($role === 'candidate') {
                    $conn->query("INSERT INTO profiles (user_id) VALUES ($user_id)");
                }
                
                header("Location: login.php?registered=1");
                exit();
            } else {
                $error = "Error: " . $conn->error;
            }
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<section class="section" style="display: flex; align-items: center; justify-content: center; min-height: 80vh;">
    <div class="glass-panel" style="width: 100%; max-width: 500px; padding: 2.5rem;">
        <h2 style="text-align: center; margin-bottom: 2rem;">Create Account</h2>
        
        <?php if($error): ?>
            <div style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" required class="form-control">
            </div>
            
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" required class="form-control">
            </div>
            
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" required class="form-control">
            </div>

            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" required class="form-control">
            </div>

            <div class="form-group">
                <label class="form-label">I am a...</label>
                <select name="role" class="form-control">
                    <option value="candidate">Candidate (Looking for jobs)</option>
                    <option value="admin">Recruiter (Hiring)</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Sign Up</button>
            
            <p style="text-align: center; margin-top: 1.5rem; color: var(--text-muted);">
                Already have an account? <a href="login.php" style="color: var(--primary); font-weight: 600;">Log in</a>
            </p>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
