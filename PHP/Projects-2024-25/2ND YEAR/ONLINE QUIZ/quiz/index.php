<?php
session_start();
include 'includes/db.php';

// Fetch available quizzes
$stmt = $pdo->query("SELECT * FROM quizzes");
$quizzes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Quiz Application</title>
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

        header {
            background-color: #000000; /* Black background for header */
            color: white; /* White text color */
            padding: 20px; /* Padding for header */
            text-align: center; /* Center align text */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); /* Subtle shadow */
        }

        nav {
            margin: 10px 0; /* Margin for navigation */
        }

        nav a {
            color: white; /* White color for links */
            text-decoration: none; /* Remove underline */
            margin: 0 15px; /* Margin between links */
            font-weight: bold; /* Bold links */
        }

        nav a:hover {
            text-decoration: underline; /* Underline on hover */
        }

        main {
            max-width: 800px; /* Max width for main content */
            margin: 20px auto; /* Center the main content */
            padding: 20px; /* Padding for main content */
            background-color: #f9f9f9; /* Light gray background for main content */
            border-radius: 5px; /* Rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        h1, h2 {
            color: #000000; /* Black color for headings */
            margin-bottom: 15px; /* Space below headings */
        }

        .quiz-container {
            background-color: #ffffff; /* White background for quiz container */
            padding: 15px; /* Padding for quiz container */
            border: 1px solid #000000; /* Black border */
            border-radius: 5px; /* Rounded corners */
            margin-bottom: 20px; /* Space between quiz containers */
            transition: box-shadow 0.3s; /* Smooth transition for hover effect */
        }

        .quiz-container:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); /* Shadow on hover */
        }

        ul {
            list-style-type: none; /* Remove bullet points */
            padding: 0; /* Remove padding */
        }

        li {
            padding: 10px; /* Padding for list items */
            border-bottom: 1px solid #ddd; /* Light border for list items */
        }

        li:last-child {
            border-bottom: none; /* Remove border for the last item */
        }

        footer {
            text-align: center; /* Center align footer text */
            padding: 15px; /* Padding for footer */
            background-color: #000000; /* Black background for footer */
            color: white; /* White text color */
            position: relative; /* Position relative for footer */
            bottom: 0; /* Align to bottom */
            width: 100%; /* Full width */
            margin-top: 20px; /* Space above footer */
        }

        footer p {
            margin: 0; /* Remove margin for footer paragraph */
        }

        .admin-panel {
            margin-top: 20px; /* Space above admin panel */
            padding: 15px; /* Padding for admin panel */
            background-color: #e0e0e0; /* Light gray background for admin panel */
            border-radius: 5px; /* Rounded corners */
        }

        .admin-panel a {
            color: #000; /* Black color for admin links */
            font-weight: bold; /* Bold links */
        }
    </style>
</head>
<body>
    <header>
        <h1 style="color:#ffff"> Online Quizzzzz! </h1>
        <nav>
            <?php if (isset($_SESSION['user_id'])): ?>
            <a href="logout.php">Logout</a></p>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <h2>Available Quizzes</h2>
        <?php foreach ($quizzes as $quiz): ?>
            <div class="quiz-container">
                <h3><?php echo htmlspecialchars($quiz['title']); ?></h3>
                <a href="take_quiz.php?id=<?php echo $quiz['id']; ?>">Take Quiz</a>
            </div>
        <?php endforeach; ?>
    </main>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Online Quiz Application. All rights reserved.</p>
    </footer>
</body>
</html>