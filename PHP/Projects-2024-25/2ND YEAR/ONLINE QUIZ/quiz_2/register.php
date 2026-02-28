<?php
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $password]);
    $success_message = "Registration successful!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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

        .success {
            color: green; /* Green color for success messages */
            text-align: center; /* Center align success messages */
            margin-bottom: 15px; /* Space below success messages */
        }

        a {
            display: block;
            margin-top: 20px;
            text-decoration: none;
            color: #4CAF50; /* Green color for links */
            text-align: center; /* Center align link */
        }

        a:hover {
            text-decoration: underline; /* Underline on hover */
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Register</h2>
        <?php if (isset($success_message)): ?>
            <div class="success"><?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>
        <form method="POST">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Register</button>
        </form>
        <a href="login.php" style="color:rgb(0, 4, 125)">Already have an account? Login here.</a>
    </div>
</body>
</html>