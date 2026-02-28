<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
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
            background-color: #f4f4f4; /* Light background */
            color: #333; /* Default text color */
        }

        header {
            background-color: #000000; /* Black background for header */
            color: white; /* White text color */
            padding: 20px; /* Padding for header */
            text-align: center; /* Center align text */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); /* Subtle shadow */
        }

        .container {
            max-width: 800px; /* Max width for the container */
            margin: 20px auto; /* Center the container */
            padding: 20px;
            background-color: #ffffff; /* White background for the form */
            border-radius: 5px; /* Rounded corners */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        h2 {
            color: #000; /* Black color for headings */
            margin-bottom: 20px;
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
            background-color: #000000; /* Black background */
            color: white; /* White text */
            border: none;
            border-radius: 4px; /* Rounded corners */
            cursor: pointer;
            transition: background-color 0.3s; /* Smooth transition */
            width: 100%; /* Full width button */
        }

        button:hover {
            background-color: #333333; /* Darker black on hover */
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: rgb(76, 91, 175); /* Green color for the link */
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
        <h1>Admin Panel</h1>
    </header>
    <div class="container">
        <h2>Create a New Quiz</h2>
        <form method="POST">
            <label for="quiz_title">Quiz Title:</label>
            <input type="text" id="quiz_title" name="quiz_title" required>
            <button type="submit">Create Quiz</button>
        </form>

        <a href="index.php" class="back-link">Back to Home</a>
    </div>
</body>
</html>