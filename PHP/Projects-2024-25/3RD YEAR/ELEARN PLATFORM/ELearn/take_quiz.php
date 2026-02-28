<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Change 'id' to 'quiz_id' to match the expected URL parameter
$quiz_id = $_GET['quiz_id']; 
$stmt = $pdo->prepare("SELECT title FROM quizzes WHERE id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();

if (!$quiz) {
    // If the quiz does not exist, redirect or show an error
    echo "Quiz not found.";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM questions WHERE quiz_id = ?");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($quiz['title']); ?></title>
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f8ff; /* Pastel blue background */
            color: #000000; /* Black text color */
            line-height: 1.6; /* Improved line height for readability */
        }

        header {
            background-color: rgb(76, 125, 175); /* Header color */
            color: white; /* White text color */
            padding: 20px; /* Padding for header */
            text-align: center; /* Center align text */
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
            border: 1px solid #ccc; /* Light gray border for question container */
            padding: 10px; /* Padding inside question container */
            margin-bottom: 15px; /* Space below each question */
            border-radius: 5px; /* Rounded corners for question container */
            background-color: #f9f9f9; /* Light gray background for questions */
        }

        .submit-button {
            background-color: rgb(76, 125, 175); /* Button color */
            color: white; /* White text color */
            padding: 10px 15px; /* Padding for button */
            border: none; /* No border */
            border-radius: 5px; /* Rounded corners for button */
            cursor: pointer; /* Pointer cursor on hover */
            display: block; /* Make button block level */
            width: 100%; /* Full width button */
            margin-top: 20px; /* Space above the button */
            transition: background-color 0.3s; /* Smooth transition for hover effect */
        }

        .submit-button:hover {
            background-color: rgb(48, 114, 179); /* Darker blue on hover */
        }

        .error-message {
            color: red; /* Red color for error messages */
            margin-bottom: 15px; /* Space below error messages */
        }

        label {
            display: flex; /* Use flexbox for alignment */
            align-items: center; /* Center align items vertically */
            margin: 0px; /* Reduced margin between options */
            padding-left: 40px; /* Add padding to the left for spacing from the container */
        }

        input[type="radio"] {
            margin-right: 10px; /* Space between radio button and label */
        }                                                                                           
    </style>
    <script>
        function validateForm(event) {
            const answers = document.querySelectorAll('input[type="radio"]:checked');
            const totalQuestions = document.querySelectorAll('.question-container').length;
            const messageDiv = document.getElementById('error-message');

            if (answers.length < totalQuestions) {
                event.preventDefault(); // Prevent form submission
                messageDiv.innerHTML = "Please answer all questions before submitting the quiz.";
                return false;
            } else {
                messageDiv.innerHTML = ""; // Clear any previous error message
                return true; // Allow form submission
            }
        }
    </script>
</head>
<body>

<header>
    <h1><?php echo htmlspecialchars($quiz['title']); ?></h1>
</header>

<div class="container">
    <form action="submit_quiz.php" method="POST" onsubmit="return validateForm(event);">
        <input type="hidden" name="quiz_id" value="<?php echo htmlspecialchars($quiz_id); ?>">
        <?php foreach ($questions as $index => $question): ?>
            <div class="question-container">
                <h2><?php echo htmlspecialchars($index + 1 . '. ' . $question['question_text']); ?></h2>
                <?php
                $stmt = $pdo->prepare("SELECT * FROM options WHERE question_id = ?");
                $stmt->execute([$question['id']]);
                $options = $stmt->fetchAll();
                foreach ($options as $option): ?>
                    <label>
                        <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="<?php echo $option['id']; ?>">
                        <?php echo htmlspecialchars($option['option_text']); ?>
                    </label><br>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
        <div id="error-message" class="error-message"></div> <!-- Error message display -->
        <button type="submit" class="submit-button">Submit Quiz</button>
    </form>
</div>

</body>
</html>