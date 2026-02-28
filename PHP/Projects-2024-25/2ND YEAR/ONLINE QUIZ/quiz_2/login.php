<?php
session_start();
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        // Redirect based on user role
        if ($user['role'] === 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error_message = "Invalid credentials!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff; /* White background */
            color: #000000; /* Black text color */
            line-height: 1.6; /* Improved line height for readability */
        }

        .container {
            max-width: 400px; /* Max width for the container */
            margin: 100px auto; /* Center the container */
            padding: 20px;
            background-color: #f9f9f9; /* Light gray background for the form */
            border-radius: 5px; /* Rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        h2 {
            color: #000000; /* Black color for headings */
            text-align: center; /* Center align the heading */
        }

        label {
            display: block; /* Block display for labels */
            margin: 10px 0 5px; /* Spacing for labels */
        }

        input[type="text"],
        input[type="password"] {
            padding: 10px;
            margin: 5px 0;
            width: 100%;
            border: 1px solid #ccc; /* Light border */
            border-radius: 4px; /* Rounded corners */
            box-sizing: border-box; /* Include padding in width */
        }

        button {
            padding: 10px;
            background-color: #000000; /* Black background */
            color: white;
            border: none;
            border-radius: 4px; /* Rounded corners */
            cursor: pointer;
            transition: background-color 0.3s; /* Smooth transition */
            width: 100%; /* Full width button */
        }

        button:hover {
            background-color: #444444; /* Darker gray on hover */
        }

        .error {
            color: red; /* Red color for error messages */
            text-align: center; /* Center align error messages */
            margin-bottom: 15px; /* Space below error messages */
        }

        a {
            display: block;
            margin-top: 20px;
            text-decoration: none;
            color:rgb(0, 4, 125) /* Green color for links */
            text-align: center; /* Center align link */
        }

        a:hover {
            text-decoration: underline; /* Underline on hover */
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <?php if (isset($error_message)): ?>
            <div class="error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
        <form method="POST">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Login</button>
        </form>
        <a href="register.php" style="color:rgb(0, 4, 125)">Don't have an account? Register here.</a>
    </div>
</body>
</html>