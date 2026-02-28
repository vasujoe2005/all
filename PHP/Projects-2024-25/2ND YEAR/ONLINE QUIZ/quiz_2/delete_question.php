<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['question_id'])) {
    $question_id = $_GET['question_id'];

    // First, delete the associated options
    $stmt = $pdo->prepare("DELETE FROM options WHERE question_id = ?");
    $stmt->execute([$question_id]);

    // Now, delete the question from the database
    $stmt = $pdo->prepare("DELETE FROM questions WHERE id = ?");
    $stmt->execute([$question_id]);

    // Set success message in session
    $_SESSION['success_message'] = "Question deleted successfully!";
    
    // Redirect to the edit test page
    header("Location: edit_test.php?quiz_id=" . $_GET['quiz_id']); // Pass the quiz ID to the edit test page
    exit;
} else {
    echo "No question ID provided.";
}
?>