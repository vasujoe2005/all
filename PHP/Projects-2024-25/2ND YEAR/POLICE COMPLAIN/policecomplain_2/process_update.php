<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve the form data
    $id = $_POST['id'];
    $suspect_name = $_POST['suspect_name'];
    $suspect_age = $_POST['suspect_age'];
    $suspect_address = $_POST['suspect_address'];
    $suspect_phone = $_POST['suspect_phone'];
    $action_taken = $_POST['action_taken'];

    // Update the case in the database
    $sql = "UPDATE reports SET suspect_name = ?, suspect_age = ?, suspect_address = ?, suspect_phone = ?, action_taken = ?, suspect_found = 1 WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$suspect_name, $suspect_age, $suspect_address, $suspect_phone, $action_taken, $id]);

    // Fetch the crime type for redirection
    $sql = "SELECT crime_type FROM reports WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $report = $stmt->fetch(PDO::FETCH_ASSOC);

    // Redirect back to the category details page
    if ($report) {
        header("Location: category_details.php?crime_type=" . urlencode($report['crime_type']));
        exit;
    } else {
        echo "Report not found.";
        exit;
    }
} else {
    echo "Invalid request method.";
    exit;
}