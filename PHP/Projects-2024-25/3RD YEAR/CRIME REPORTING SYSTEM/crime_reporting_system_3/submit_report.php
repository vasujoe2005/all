<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_name = $_POST['user_name'];
    $crime_type = $_POST['crime_type'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    
    // Get the date and time from the form
    $report_date = $_POST['report_date'];
    $report_time = $_POST['report_time'];
    
    // Combine date and time into a single datetime string
    $report_datetime = $report_date . ' ' . $report_time;

    // Get the victim's phone number from the form
    $victim_phone = $_POST['victim_phone'];

    // Modify the SQL to include victim_phone
    $sql = "INSERT INTO reports (user_name, crime_type, description, location, report_time, victim_phone) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_name, $crime_type, $description, $location, $report_datetime, $victim_phone]);

    // Display a popup notification
    echo "<script>
            alert('Report submitted successfully!');
            window.location.href = 'index.php'; // Redirect to home after closing the alert
          </script>";
}
?>