<?php
session_start();
require 'db.php'; // Include database connection

// Handle signup
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['signup'])) {
    $phone_number = $_POST['signup_phone_number'];
    $password = password_hash($_POST['signup_password'], PASSWORD_DEFAULT); // Hash the password
    $role = 'customer'; // Default role for new users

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
    <title>Sign Up - Sports Store</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS file -->
    <style>
        /* Basic styling for the form */
        body {
            background-color: #fff5f0; /* Light coral background for the entire page */
            font-family: Arial, sans-serif; /* Set a default font */
        }

        .form-container {
            width: 300px;
            margin: 100px auto; /* Center the form vertically */
            background-color: #ffffff; /* White background for the form */
            padding: 20px;
            border: 1px solid #ff6f61; /* Coral border */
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
            color: white; /* White text color */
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

        .message {
            text-align: center; /* Center the message */
            margin: 10px 0; /* Space above and below message */
            color: red; /* Default color for error messages */
        }

        .message.success {
            color: green; /* Color for success messages */
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Sign Up</h2>
        <form method="POST" action="">
            <?php if (isset($signup_error)): ?>
                <div class="message"><?php echo $signup_error; ?></div>
            <?php endif; ?>
            <input type="text" name="signup_phone_number" placeholder="Phone Number" required>
            <input type="password" name="signup_password" placeholder="Password" required>
            <button type="submit" name="signup">Sign Up</button>
            <?php if (isset($signup_success)) echo "<p class='message success'>$signup_success</p>"; ?>
        </form>
        <div class="toggle-link">
            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
</body>
</html>