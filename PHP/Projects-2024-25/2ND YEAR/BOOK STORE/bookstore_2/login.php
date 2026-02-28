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
            header("Location: view_books.php"); // Redirect to user dashboard
        } else {
            // Handle other roles if necessary
            header("Location: view_books.php"); // Default to user dashboard for any other role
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
    <title>Login - Book Store</title> <!-- Updated title -->
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS file -->
    <style>
        /* Basic styling for the form */
        body {
            background-color: #f5f5dc; /* Light beige background for the entire page */
            font-family: 'Georgia', serif; /* Set a default font for a more literary feel */
            color: #333; /* Default text color */
        }

        .form-container {
            width: 300px;
            margin: 100px auto; /* Center the form vertically */
            background-color: #ffffff; /* White background for the form */
            padding: 20px;
            border: 1px solid #8B4513; /* SaddleBrown border */
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .form-container h2 {
            text-align: center;
            color: #8B4513; /* SaddleBrown color for the heading */
        }

        .form-container input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #8B4513; /* SaddleBrown border for inputs */
            border-radius: 5px; /* Rounded corners */
        }

        .form-container input:focus {
            border-color: #A0522D; /* Sienna on focus */
            outline: none; /* Remove outline */
        }

        .form-container button {
            width: 100%;
            padding: 10px;
            background-color: #8B4513; /* SaddleBrown background for button */
            color: white; /* White text color */
            border: none; /* Remove border */
            border-radius: 5px; /* Rounded corners */
            cursor: pointer; /* Pointer cursor on hover */
            transition: background-color 0.3s; /* Smooth transition */
        }

        .form-container button:hover {
            background-color: #A0522D; /* Sienna on hover */
        }

        .toggle-link {
            text-align: center;
            margin-top: 10px;
        }

        .toggle-link a {
            color: #8B4513; /* SaddleBrown color for the link */
            text-decoration: none; /* Remove underline */
        }

        .toggle-link a:hover {
            text-decoration: underline; /* Underline on hover */
        }

        .message {
            text-align: center; /* Center the message */
            margin: 10px 0; /* Space above and below message */
            color: red; /* Default color for error messages */
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        <form method="POST" action="">
            <?php if (isset($login_error)): ?>
                <div class="message"><?php echo $login_error; ?></div>
            <?php endif; ?>
            <input type="text" name=" phone_number" placeholder="Phone Number" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        <div class="toggle-link">
            <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
        </div>
    </div>
</body>
</html>