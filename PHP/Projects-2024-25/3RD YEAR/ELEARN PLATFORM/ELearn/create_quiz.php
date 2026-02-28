<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'educator') {
    header("Location: login.php");
    exit;
}

// Create a new quiz
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['quiz_title'])) {
    $title = $_POST['quiz_title'];
    $stmt = $pdo->prepare("INSERT INTO quizzes (title, created_by) VALUES (?, ?)");
    $stmt->execute([$title, $_SESSION['user_id']]);
    $quiz_id = $pdo->lastInsertId();
    $_SESSION['success_message'] = "Quiz created successfully! You can now add questions.";
    header("Location: edit_test.php?quiz_id=$quiz_id"); // Redirect to edit test page
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Quiz</title>
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f8ff; /* Pastel blue background */
            color: #333; /* Dark text color */
            line-height: 1.6; /* Improved line height for readability */
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: rgb(76, 125, 175); /* Header color */
            color: white; /* White text color */
            padding: 20px; /* Padding for header */
        }

        .header-left h1 {
            margin: 0;
        }

        .header-right a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            padding: 10px 15px;
            background-color: rgb(76, 125, 175); /* Button color */
            border-radius: 5px;
        }

        .header-right a:hover {
            background-color: rgb(48, 114, 179); /* Darker button color on hover */
        }

        .container {
            max-width: 800px; /* Max width for the container */
            margin: 20px auto; /* Center the container */
            padding: 20px;
            background-color: #ffffff; /* White background for the form */
            border-radius: 5px; /* Rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        h2 {
            color: rgb(76, 125, 175); /* Blue color for headings */
            margin-bottom: 20px; /* Space below headings */
        }

        label {
            display: block; /* Block display for labels */
            margin: 10px 0 5px; /* Spacing for labels */
        }

        input[type="text"] {
            padding: 10px;
            margin: 5px 0;
            width: 100%;
            border: 1px solid #ccc; /* Light border */
            border-radius: 4px; /* Rounded corners */
            box-sizing: border-box; /* Include padding in width */
        }

        button {
            padding: 10px;
            background-color: rgb(76, 125, 175); /* Blue background for buttons */
            color: white; /* White text */
            border: none;
            border-radius: 4px; /* Rounded corners */
            cursor: pointer;
            transition: background-color 0.3s; /* Smooth transition */
            width: 100%; /* Full width button */
        }

        button:hover {
            background-color: rgb(48, 114, 179); /* Darker blue on hover */
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: rgb(76, 125, 175); /* Blue color for the link */
        }

        .back-link:hover {
            text-decoration: underline; /* Underline on hover */
        }

        .alert {
            padding: 10px;
            background-color: #f44336; /* Red background for alerts */
            color: white;
            margin-bottom: 15px;
            border-radius: 4px; /* Rounded corners */
        }

        .success {
            background-color: rgb(0, 4, 125); /* Green background for success messages */
        }
    </style>
</head>
<body>
    <header>
        <div class="header-left">
            <h1>E-Learning Platform</h1>
        </div>
        <div class="header-right">
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="login.php">Login</a>
                <a href="signup.php">Sign Up</a>
            <?php else: ?>
                <a href="logout.php">Logout</a>
            <?php endif; ?>
        </div>
    </header>
    <div class="container">
        <h2>Create a New Quiz</h2>
        <form method="POST">
            <label for="quiz_title">Quiz Title:</label>
            <input type="text" id="quiz_title" name="quiz_title" required>
            <button type="submit">Create Quiz</button>
        </form>

        <a href="staff_dashboard.php" class="back-link">Back to Home</a>
    </div>
</body>
</html>