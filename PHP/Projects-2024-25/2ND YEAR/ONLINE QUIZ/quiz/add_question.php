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



// Add questions and options
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['question_text'])) {
    $question_text = $_POST['question_text'];
    $options = $_POST['options'];
    $correct_option = $_POST['correct_option'];

    // Insert the question
    $stmt = $pdo->prepare("INSERT INTO questions (quiz_id, question_text) VALUES (?, ?)");
    $stmt->execute([$quiz_id, $question_text]);
    $question_id = $pdo->lastInsertId();

    // Insert the options
    foreach ($options as $index => $option) {
        $is_correct = ($index == $correct_option) ? 1 : 0; // Mark the correct option
        $stmt = $pdo->prepare("INSERT INTO options (question_id, option_text, is_correct) VALUES (?, ?, ?)");
        $stmt->execute([$question_id, $option, $is_correct]);
    }

    $_SESSION['success_message'] = "Question added successfully!";
    header("Location: edit_test.php?quiz_id=" . $quiz_id); // Redirect to edit test page
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Questions</title>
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

        input[type="text"],
        select {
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
            color:rgb(76, 91, 175); /* Green color for the link */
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
            background-color:rgb(0, 4, 125); /* Green background for success messages */
        }
    </style>
    <script>
        function addOption() {
            const optionsContainer = document.getElementById('optionsContainer');
            const newOption = document.createElement('input');
            newOption.type = 'text'; // Corrected this line
            newOption.name = 'options[]';
            newOption.placeholder = 'Option';
            newOption.required = true; // Make this field required
            optionsContainer.appendChild(newOption);
            updateCorrectOptionDropdown(); // Update dropdown after adding a new option
        }   

        function updateCorrectOptionDropdown() {
            const options = document.getElementsByName('options[]');
            const correctOptionSelect = document.getElementById('correctOptionSelect');
            correctOptionSelect.innerHTML = ''; // Clear existing options

            options.forEach((option, index) => {
                const newOption = document.createElement('option');
                newOption.value = index; // Use 0-based index for internal logic
                newOption.textContent = `Option ${index + 1}`; // Display as 1-based index
                correctOptionSelect.appendChild(newOption);
            });
        }
    </script>
</head>
<body>
    <header>
        <h1 style="color:#ffff">Add Question to <?php echo htmlspecialchars($quiz['title']); ?></h1>
    </header>
    <div class="container">
        <h2>Add Questions to Quiz</h2>
        <form method="POST">
            <input type="hidden" name="quiz_id" value="<?php echo htmlspecialchars($quiz_id); ?>">
            
            <label for="question_text">Question:</label>
            <input type="text" id="question_text" name="question_text" required>
            
            <div id="optionsContainer">
                <input type="text" name="options[]" placeholder="Option" required oninput="updateCorrectOptionDropdown()"><br>
            </div>
            
            <button type="button" onclick="addOption()">+ Add Option</button><br>
            
            <label for="correctOptionSelect">Correct Option:</label>
            <select name="correct_option" id="correctOptionSelect" required>
                <option value="" disabled selected>Select the correct option</option>
            </select><br>
            
            <button type="submit">Add Question</button>
        </form>

        <a href="admin.php" class="back-link">Back to Home</a>
    </div>

    <script>
        // Initialize the dropdown when the page loads
        document.addEventListener('DOMContentLoaded', updateCorrectOptionDropdown);
    </script>
</body>
</html>