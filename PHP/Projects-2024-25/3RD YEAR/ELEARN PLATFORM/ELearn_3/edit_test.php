<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'educator') {
    header("Location: login.php");
    exit;
}

$quiz_id = $_GET['quiz_id'] ?? null;
$stmt = $pdo->prepare("SELECT title FROM quizzes WHERE id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();

$success_message = "";
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']); // Clear the message after displaying
}

// Fetch quiz questions along with their options
$stmt = $pdo->prepare("
    SELECT q.id AS question_id, q.question_text, o.option_text 
    FROM questions q 
    LEFT JOIN options o ON q.id = o.question_id 
    WHERE q.quiz_id = ?
");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$quiz) {
    header("Location: staff_dashboard.php"); // Redirect if quiz not found
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Test</title>
    <script>
        // Function to display the alert message
        function showAlert(message) {
            alert(message);
        }
    </script>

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
            background-color: rgb(76, 125, 175); /* Header color */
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
            background-color: #ffffff; /* White background for the container */
            border-radius: 5px; /* Rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        h2 {
            color: rgb(76, 125, 175); /* Blue color for headings */
            margin-bottom: 10px; /* Space below headings */
        }

        .question-container {
            border: 1px solid rgb(76, 125, 175); /* Blue border */
            border-radius: 5px; /* Rounded corners */
            padding: 15px; /* Padding for question container */
            margin-bottom: 15px; /* Space between question containers */
            background-color: #ffffff; /* White background for question */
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
            color: rgb(76, 125, 175); /* Blue color for links */
            text-decoration: none; /* Remove underline */
        }

        a:hover {
            text-decoration: underline; /* Underline on hover */
        }

        footer {
            text-align: center; /* Center align footer text */
            padding: 15px; /* Padding for footer */
            background-color: rgb(76, 125, 175); /* Blue background for footer */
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
        <h1>Editing of <?php echo htmlspecialchars($quiz['title']); ?></h1>
    </header>

    <div class="container">
        <?php if ($success_message): ?>
            <script>
                // Call the showAlert function with the success message
                showAlert("<?php echo addslashes($success_message); ?>");
            </script>
        <?php endif; ?>
        <h2>Questions</h2>
        <?php 
        // Group options by question
        $grouped_questions = [];
        foreach ($questions as $row) {
            $grouped_questions[$row['question_id']]['question_text'] = $row['question_text'];
            $grouped_questions[$row['question_id']]['options'][] = $row['option_text'];
        }
        $serial_number = 1;
        foreach ($grouped_questions as $question_id => $question_data): ?>
            <div class="question-container">
                <h3><?php echo $serial_number . '. ' . htmlspecialchars($question_data['question_text']); ?></h3>
                <p>
                    <?php 
                    // Display options
                    echo isset($question_data['options']) ? implode(', ', array_map('htmlspecialchars', $question_data['options'])) : 'No options available'; 
                    ?>
                </p>
                <p>
                    <a href="edit_question.php?question_id=<?php echo $question_id; ?>">Edit</a> | 
                    <a href="delete_question.php?question_id=<?php echo $question_id; ?>">Delete</a>
                </p>
            </div>
            <?php $serial_number++;?>
        <?php endforeach; ?>

        <h2>Add More Questions</h2>
        <p><a href="add_question.php?quiz_id=<?php echo $quiz_id; ?>">Click here to add more questions</a></p>

        <a href="staff_dashboard.php">Back to Staff Panel</a>
    </div>

    
</body>
</html>