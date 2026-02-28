<?php
session_start();

require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $account_number = $_POST['account_number'];
    $pin = $_POST['pin'];

    $query = "SELECT * FROM users WHERE account_number = ?";
    $stmt = executeQuery($conn, $query, 's', [$account_number]);
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Check if the account is admin
        if ($row['account_number'] == 'admin') {
            // Admin's PIN is hardcoded as '123'
            if ($pin === '123') {
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['account_number'] = $row['account_number'];
                header("Location: admin_dashboard.php");
                exit();
            } else {
                $error = "Invalid PIN for admin account";
            }
        } else {
            // For regular users, compare the plain text PIN
            if ($pin === $row['pin']) {
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['account_number'] = $row['account_number'];
                header("Location: account_details.php");
                exit();
            } else {
                $error = "Invalid PIN";
            }
        }
    } else {
        $error = "Account not found";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Loan Management System - Login</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1a1a2e; /* Dark blue background */
            color: #eaeaea; /* Light text color */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background-color: #16213e; /* Darker blue for the container */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            width: 400px; /* Adjusted width for better appearance */
            text-align: center;
        }
        h1 {
            color: #d5006d; /* Pink color */
            margin-bottom: 20px;
        }
        h2 {
            color: #ff6f61; /* Lighter pink color */
            margin-bottom: 20px;
        }
        input[type="text"], input[type="password"] {
            width: 96%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #0f3460; /* Darker blue for input fields */
            color: #eaeaea; /* Light text color for input fields */
        }
        input[type="text"]::placeholder, input[type="password"]::placeholder {
            color: #eaeaea; /* Light placeholder text */
        }
        button {
            background-color: #d5006d; /* Pink color for button */
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        button:hover {
            background-color: #ff6f61; /* Lighter pink on hover */
        }
        .error {
            color: #ff4d4d; /* Red color for error messages */
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Online Banking System</h1>
        <h2>Login</h2>
        <form method="post">
            <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
            <input type="text" name="account_number" placeholder="Account Number" required>
            <input type="password" name="pin" placeholder="PIN" required>
            <button type="submit">Login</button>
        </form>
        <div class="login-link">
            Don't have an account? <a href="signup.php">Sign Up here</a>
        </div>
    </div>
</body>
</html>