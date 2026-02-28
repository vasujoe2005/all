<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'educator') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['question_id'])) {
    $question_id = $_GET['question_id'];

    // Fetch the quiz ID associated with the question
    $stmt = $pdo->prepare("SELECT quiz_id FROM questions WHERE id = ?");
    $stmt->execute([$question_id]);
    $question = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$question) {
        echo "Question not found.";
        exit;
    }

    $quiz_id = $question['quiz_id']; // Get the quiz ID

    // First, delete the associated options
    $stmt = $pdo->prepare("DELETE FROM options WHERE question_id = ?");
    $stmt->execute([$question_id]);

    // Now, delete the question from the database
    $stmt = $pdo->prepare("DELETE FROM questions WHERE id = ?");
    $stmt->execute([$question_id]);

    // Set success message in session
    $_SESSION['success_message'] = "Question deleted successfully!";
    
    // Redirect to the edit test page
    header("Location: edit_test.php?quiz_id=" . $quiz_id);
    exit;
} else {
    echo "No question ID provided.";
}
?>