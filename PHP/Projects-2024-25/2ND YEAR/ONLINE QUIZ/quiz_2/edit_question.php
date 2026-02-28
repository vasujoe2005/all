<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['question_id'])) {
    $question_id = $_GET['question_id'];

    // Fetch the question details
    $stmt = $pdo->prepare("SELECT * FROM questions WHERE id = ?");
    $stmt->execute([$question_id]);
    $question = $stmt->fetch();

    if (!$question) {
        echo "Question not found.";
        exit;
    }

    // Fetch options for the question
    $stmt = $pdo->prepare("SELECT * FROM options WHERE question_id = ?");
    $stmt->execute([$question_id]);
    $options = $stmt->fetchAll();

    // Fetch the quiz title
    $stmt = $pdo->prepare("SELECT title FROM quizzes WHERE id = ?");
    $stmt->execute([$question['quiz_id']]);
    $quiz = $stmt->fetch();
} else {
    echo "No question ID provided.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_question = $_POST['question'];
    $options = $_POST['options']; // Assuming options are sent as an array
    $correct_option = $_POST['correct_option'];

    // Update the question in the database
    $stmt = $pdo->prepare("UPDATE questions SET question_text = ? WHERE id = ?");
    $stmt->execute([$new_question, $question_id]);

    // Update options
    foreach ($options as $option_id => $option_text) {
        $stmt = $pdo->prepare("UPDATE options SET option_text = ? WHERE id = ?");
        $stmt->execute([$option_text, $option_id]);
    }

    // Update the correct answer
    $stmt = $pdo->prepare("UPDATE options SET is_correct = 0 WHERE question_id = ?");
    $stmt->execute([$question_id]); // Set all options to not correct

    $stmt = $pdo->prepare("UPDATE options SET is_correct = 1 WHERE id = ?");
    $stmt->execute([$correct_option]); // Set the selected option as correct

    // Set success message in session
    // After updating the question
    $_SESSION['success_message'] = "Question updated successfully!";
    header("Location: edit_test.php?quiz_id=" . $question['quiz_id']);
    exit;
    // Redirect to the edit test page
    header("Location: edit_test.php?quiz_id=" . $question['quiz_id']); // Pass the quiz ID to the edit test page
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Question</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0; /* Remove default margin */
            padding: 0; /* Remove default padding */
            background-color: #ffffff; /* White background */
            color: #000000; /* Black text */
        }
        header {
            background-color: #000000; /* Black background for header */
            color: white; /* White text color */
            padding: 30px; /* Padding for header */
            text-align: center; 
            margin-bottom: 50px;
            width: 100%; /* Ensure header takes full width */
            position: relative; /* Position relative to avoid any overflow issues */
            left: 0; /* Align to the left */
            top: 0; /* Align to the top */
        }
        h1 {
            color: #ffffff; /* White header text */
            text-align: center; /* Center align header */
            margin: 0; /* Remove margin to avoid spacing issues */
        }
        label {
            display: block;
            margin: 10px 0 5px;
        }
        input[type="text"], select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #cccccc; /* Light gray border */
            border-radius: 4px; /* Rounded corners */
            background-color: #f9f9f9; /* Light gray background for inputs */
            color: #000000; /* Black text */
        }
        button {
            padding:  10px 15px;
            background-color: #000000; /* Black background for buttons */
            color: white; /* White text */
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%; /* Full width button */
        }
        button:hover {
            background-color: #333333; /* Darker black on hover */
        }
        .container {
            max-width: 600px; /* Max width for the container */
            margin: 0 auto; /* Center the container */
            padding: 20px;
            background-color: #f9f9f9; /* Light gray background for the container */
            border-radius: 5px; /* Rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }
    </style>
</head>
<body>
    <header>
        <h1 style="color:#ffff">Editing of <?php echo htmlspecialchars($quiz['title']); ?></h1>
    </header>
    <div class="container">
        <h1 style="color:#444">Edit Question</h1>
        <form method="POST">
            <label for="question">Question:</label>
            <input type="text" name="question" value="<?php echo htmlspecialchars($question['question_text']); ?>" required>
            <label for="options">Options:</label>
            <?php foreach ($options as $option): ?>
                <input type="text" name="options[<?php echo $option['id']; ?>]" value="<?php echo htmlspecialchars($option['option_text']); ?>" required>
            <?php endforeach; ?>

            <label for="correct_option">Correct Option:</label>
            <select name="correct_option" required>
                <?php foreach ($options as $option): ?>
                    <option value="<?php echo $option['id']; ?>" <?php echo $option['is_correct'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($option['option_text']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Update Question</button>
        </form>
    </div>
</body>
</html>