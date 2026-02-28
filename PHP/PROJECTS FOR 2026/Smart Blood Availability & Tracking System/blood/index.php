
<?php
include 'includes/db.php';
include 'includes/session.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $message = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hashed'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_blood_group'] = $user['blood_group'];

            // Redirect based on role
            switch ($user['role']) {
                case 'donor':
                    header('Location: donor/dashboard_donor.php');
                    break;
                case 'receiver':
                    header('Location: receiver/dashboard_receiver.php');
                    break;
                case 'admin':
                    header('Location: admin/dashboard_admin.php');
                    break;
            }
            exit();
        } else {
            $message = 'Invalid email or password.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Blood System - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #dc3545, #ffffff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            padding: 40px;
            width: 100%;
            max-width: 400px;
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header h2 {
            color: #dc3545;
            font-weight: bold;
        }
        .btn-login {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .btn-login:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        .signup-links {
            text-align: center;
            margin-top: 20px;
        }
        .signup-links a {
            color: #dc3545;
            text-decoration: none;
        }
        .signup-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h2>🩸Smart Blood Availability & Tracking System</h2>
            <p>Login to your account</p>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-login btn-block w-100">Login</button>
        </form>

        <div class="signup-links">
            <p>New user? <a href="signup_donor.php">Sign up as Donor</a> | <a href="signup_receiver.php">Sign up as Receiver</a></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
