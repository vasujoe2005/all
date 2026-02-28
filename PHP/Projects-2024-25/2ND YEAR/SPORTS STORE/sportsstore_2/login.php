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
    <title>Login - Sports Store</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS file -->
    <style>
        /* Basic styling for the form */
        body {
            background-color: #fff5f0; /* Light coral background for the entire page */
            font-family: Arial, sans-serif; /* Set a default font */
            color: #333; /* Default text color */
        }

        .form-container {
            width: 300px;
            margin: 100px auto; /* Center the form vertically */
            background-color: #ffffff; /* White background for the form */
            padding: 20px;
            border: 1px solid #ff6f61; /* Coral border around the form */
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .form-container h2 {
            text-align: center;
            color: #ff6f61; /* Coral color for the heading */
        }

        .form-container input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ff6f61; /* Coral border for inputs */
            border-radius: 5px; /* Rounded corners */
        }

        .form-container input:focus {
            border-color: #ff7043; /* Darker coral on focus */
            outline: none; /* Remove outline */
        }

        .form-container button {
            width: 100%;
            padding: 10px;
            background-color: #ff6f61; /* Coral background for button */
            color: #fff; /* White text color */
            border: none; /* Remove border */
            border-radius: 5px; /* Rounded corners */
            cursor: pointer; /* Pointer cursor on hover */
            transition: background-color 0.3s; /* Smooth transition */
        }

        .form-container button:hover {
            background-color: #ff7043; /* Darker coral on hover */
        }

        .toggle-link {
            text-align: center;
            margin-top: 10px;
        }

        .toggle-link a {
            color: #ff6f61; /* Coral color for the link */
            text-decoration: none; /* Remove underline */
        }

        .toggle-link a:hover {
            text-decoration: underline; /* Underline on hover */
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        <form method="POST" action="">
            <input type="text" name="phone_number" placeholder="Phone Number" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
            <?php if (isset($login_error)) echo "<p style='color:red;'>$login_error</p>"; ?>
        </form>
        <div class="toggle-link">
            <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
        </div>
    </div>
 </body>
</html>