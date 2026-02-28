<?php
session_start();
require 'db.php'; // Include database connection

// Handle signup
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['signup'])) {
    $phone_number = $_POST['signup_phone_number'];
    $password = password_hash($_POST['signup_password'], PASSWORD_DEFAULT); // Hash the password
    $role = 'user'; // Default role for new users

    // Check if the phone number already exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE phone_number = ?");
    $stmt->execute([$phone_number]);
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        // Phone number already exists
        $signup_error = "This phone number is already registered. Please use a different number.";
    } else {
        // Insert user into the database
        $stmt = $pdo->prepare("INSERT INTO users (phone_number, password, role) VALUES (?, ?, ?)");
        if ($stmt->execute([$phone_number, $password, $role])) {
            $signup_success = "User  registered successfully. You can now log in.";
        } else {
            $signup_error = "Error: " . $stmt->errorInfo()[2];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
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
        .message .success {
            color: green;
        }
        .message .error {
            color: red;
        }
    </style>
</head>
<body>
    <header>
        <h1 >Online Shopping System</h1>
            <div class="button-container">
                <a href="index.php" class="btn">Home</a>
            </div>
    </header>
    <div class="form-container">
        <h2>Sign Up</h2>
        <form method="POST" action="">
            <input type="text" name="signup_phone_number" placeholder="Phone Number" required>
            <input type="password" name="signup_password" placeholder="Password" required>
            <button type="submit" name="signup">Sign Up</button>
            <div class="message">
                <?php if (isset($signup_success)) echo "<p class='success'>$signup_success</p>"; ?>
                <?php if (isset($signup_error)) echo "<p class='error'>$signup_error</p>"; ?>
            </div>
        </form>
        <div class="toggle-link">
            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
</body>
</html>