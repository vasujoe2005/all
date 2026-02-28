<?php
session_start();
require 'db.php'; // Include database connection

// Initialize message variable
$message = "";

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
        $message = "This phone number is already registered. Please use a different number.";
    } else {
        // Insert user into the database
        $stmt = $pdo->prepare("INSERT INTO users (phone_number, password, role) VALUES (?, ?, ?)");
        if ($stmt->execute([$phone_number, $password, $role])) {
            $message = "User  registered successfully. You can now log in.";
        } else {
            $message = "Error: " . $stmt->errorInfo()[2];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up - Book Store</title> <!-- Updated title -->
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
            <?php if ($message): ?>
                <div class="message <?php echo strpos($message, 'successfully') !== false ? 'success' : ''; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            <input type="text" name="signup_phone_number" placeholder="Phone Number" required>
            <input type="password" name="signup_password" placeholder="Password" required>
            <button type="submit" name="signup">Sign Up</button>
        </form>
        <div class="toggle-link">
            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
</body>
</html>