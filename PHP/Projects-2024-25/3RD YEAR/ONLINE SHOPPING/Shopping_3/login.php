<?php
session_start();
require 'db.php'; // Include database connection

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $phone_number = $_POST['phone_number'];
    $password = $_POST['password'];

    // Fetch user from the database
    $stmt = $pdo->prepare("SELECT * FROM users WHERE phone_number = ?");
    $stmt->execute([$phone_number]);
    $user = $stmt->fetch();

    // Verify password
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['phone_number'] = $user['phone_number'];
        $_SESSION['role'] = $user['role'];

        // Redirect based on role
        if ($user['role'] === 'shopkeeper') {
            header("Location: shopkeeper_dashboard.php"); // Redirect to shopkeeper dashboard
        } elseif ($user['role'] === 'customer') {
            header("Location: view_products.php"); // Redirect to user dashboard
        } else {
            // Handle other roles if necessary
            header("Location: view_products.php"); // Default to user dashboard for any other role
        }
        exit();
    } else {
        $login_error = "Invalid phone number or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS file -->
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color:rgb(171, 219, 166);
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #4CAF50;
            color: white;
            padding: 10px 0;
            text-align: center;
        }
        .form-container {
            width: 100%;
            max-width: 400px;
            margin: 50px auto;
            background-color: #f4f4f4;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .form-container input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            transition: border-color 0.3s;
        }
        .form-container input:focus {
            border-color: #4CAF50;
            outline: none;
        }
        .form-container button {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .form-container button:hover {
            background-color: #45a049;
        }
        .toggle-link {
            text-align: center;
            margin-top: 20px;
        }
        .toggle-link a {
            color: #4CAF50;
            text-decoration: none;
        }
        .toggle-link a:hover {
            text-decoration: underline;
        }
        .message {
            text-align: center;
            margin: 10px 0;
        }
        .message p {
            margin: 0;
        }
        .message .error {
            color: red;
        }
    </style>
</head>
<body>
    <header>
        <h1>Online Shopping System</h1>
            <div class="button-container">
                <a href="index.php" class="btn">Home</a>
            </div>
    </header>
    <div class="form-container">
        <h2>Login</h2>
        <form method="POST" action="">
            <input type="text" name="phone_number" placeholder="Phone Number" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
            <div class="message">
                <?php if (isset($login_error)) echo "<p class='error'>$login_error</p>"; ?>
            </div>
        </form>
        <div class="toggle-link">
            <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
        </div>
    </div>
</body>
</html>