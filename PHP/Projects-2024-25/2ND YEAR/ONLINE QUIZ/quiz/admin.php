<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Fetch available quizzes to display
$stmt = $pdo->query("SELECT * FROM quizzes");
$quizzes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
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

        p {
            margin: 10px 0; /* Margin for paragraphs */
        }

        a {
            color: rgb(0, 4, 125); /* Color for links */
            text-decoration: none; /* Remove underline */
        }

        a:hover {
            text-decoration: underline; /* Underline on hover */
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
        <h1>Admin Panel</h1>
    </header>

    <div class="container">
        <h2>Create a New Quiz</h2>
        <p><a href="create_quiz.php">Click here to create a new quiz</a></p>

        <h2>Existing Quizzes</h2>
        <table>
            <thead>
                <tr>
                    <th>Quiz Title</th>
                    <th>Edit Test</th>
                    <th>Review Scores</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($quizzes) > 0): ?>
                    <?php foreach ($quizzes as $quiz): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($quiz['title']); ?></td>
                            <td><a href="edit_test.php?quiz_id=<?php echo $quiz['id']; ?>">Edit Test</a></td>
                            <td><a href="review.php?quiz_id=<?php echo $quiz['id']; ?>">Review Scores</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3">No quizzes available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="index.php">Back to Home</a>
    </div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Online Quiz Application. All rights reserved.</p>
    </footer>
</body>
</html>