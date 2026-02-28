<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Get the quiz ID from the URL
$quiz_id = isset($_GET['quiz_id']) ? intval($_GET['quiz_id']) : 0;
$quiz_id = $_GET['quiz_id'] ?? null;
$stmt = $pdo->prepare("SELECT title FROM quizzes WHERE id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();

// Fetch user scores for the specific quiz
$stmt = $pdo->prepare("SELECT users.username, results.score FROM results JOIN users ON results.user_id = users.id WHERE results.quiz_id = ?");
$stmt->execute([$quiz_id]);
$user_scores = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Scores Review</title>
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

        h1 {
            margin: 0; /* Remove default margin */
        }

        .container {
            max-width: 800px; /* Max width for the container */
            margin: 20px auto; /* Center the container */
            padding: 20px;
            background-color: #f9f9f9; /* Light gray background for the container */
            border-radius: 5px; /* Rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        h2 {
            color: #000000; /* Black color for headings */
            margin-bottom: 10px; /* Space below headings */
        }

        table {
            width: 100%; /* Full width table */
            border-collapse: collapse; /* Collapse borders */
        }

        th, td {
            padding: 10px; /* Padding for table cells */
            border: 1px solid #ddd; /* Light border for table cells */
            text-align: left; /* Left align text */
        }

        th {
            background-color: #f2f2f2; /* Light gray background for header */
        }

        a {
            color: rgb(0, 4, 125); /* Color for links */
            text-decoration: none; /* Remove underline */
        }

        a:hover {
            text-decoration: underline; /* Underline on hover */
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
    </style>
</head>
<body>
    <header>
        <h1 style="color:#ffff">Score Review of <?php echo htmlspecialchars($quiz['title']); ?></h1>
    </header>

    <div class="container">
        <h2>Scores of Users</h2>
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($user_scores) > 0): ?>
                    <?php foreach ($user_scores as $score): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($score['username']); ?></td>
                            <td><?php echo htmlspecialchars($score['score']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2">No scores available for this quiz.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="admin.php">Back to Admin Panel</a>
    </div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Online Quiz Application. All rights reserved.</p>
    </footer>
</body>
</html>