<?php
session_start();
require 'db.php';

$message = ''; // Variable to hold the message

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $applicationId = $_POST['application_id'];
    $newStatus = $_POST['action'];
    
    // Fetch application details
    $stmt = $conn->prepare("SELECT user_id, course, status, admission_type FROM applications WHERE id = ?");
    $stmt->bind_param("i", $applicationId);
    $stmt->execute();
    $result = $stmt->get_result();
    $application = $result->fetch_assoc();

    // Check if the application exists
    if (!$application) {
        $message = "Application not found.";
    } else {
        // Check if the application is accepted
        if ($newStatus === 'accepted') {
            // Check available seats in the courses table
            $stmt = $conn->prepare("SELECT id, available_seats FROM courses WHERE course_name = ?");
            $stmt->bind_param("s", $application['course']);
            $stmt->execute();
            $result = $stmt->get_result();
            $courseDetails = $result->fetch_assoc();

            // Check the number of accepted lateral entry applications
            if ($application['admission_type'] === 'lateral_entry') {
                $stmt = $conn->prepare("SELECT COUNT(*) AS accepted_count FROM applications WHERE course = ? AND admission_type = 'lateral_entry' AND status = 'accepted'");
                $stmt->bind_param("s", $application['course']);
                $stmt->execute();
                $result = $stmt->get_result();
                $countDetails = $result->fetch_assoc();
                $acceptedCount = $countDetails['accepted_count'];

                if ($acceptedCount >= 4) {
                    $message = "Cannot accept application. Maximum of 4 lateral entry applications already accepted for this course.";
                }
            }

            if ($courseDetails && $courseDetails['available_seats'] > 0) {
                // Update the application status in the database
                $stmt = $conn->prepare("UPDATE applications SET status = ? WHERE id = ?");
                $stmt->bind_param("si", $newStatus, $applicationId);
                $stmt->execute();

                // Reduce the available seats in the courses table
                $stmt = $conn->prepare("UPDATE courses SET available_seats = available_seats - 1 WHERE course_name = ?");
                $stmt->bind_param("s", $application['course']);
                $stmt->execute();

                $message = "Application status updated to accepted.";
            } else {
                $message = "Cannot accept application. No available seats for the selected course.";
            }
        } else {
            // Handle decline action
            if ($application['status'] === 'accepted' && $newStatus === 'declined') {
                // Increment the available seats if the application was accepted
                $stmt = $conn->prepare("UPDATE courses SET available_seats = available_seats + 1 WHERE course_name = ?");
                $stmt->bind_param("s", $application['course']);
                $stmt->execute();
            }

            // Update the application status for declined or held
            $stmt = $conn->prepare("UPDATE applications SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $newStatus, $applicationId);
            $stmt->execute();

            $message = "Application status updated to $newStatus.";
        }
    }
}

// Fetch applications with user names
$stmt = $conn->prepare("SELECT a.id AS application_id, a.user_id, a.admission_type, a.course, a.status, a.full_name FROM applications a JOIN users u ON a.user_id = u.id");
$stmt->execute();
$result = $stmt->get_result();

$applicationsBycourse = [];
while ($application = $result->fetch_assoc()) {
    // Group applications by course
    $applicationsBycourse[$application['course']][] = $application;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0 , 0, 0, 0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: rgb(76, 112, 175);
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        button {
            padding: 5px 10px;
            margin: 0 5px;
            background-color: rgb(76, 112, 175);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: rgb(69, 84, 160);
        }
        .logout {
            text-align: center;
            margin-top: 20px;
        }
        .track-seats {
            display: inline-block; /* Change to inline-block for better sizing */
            margin: 20px auto;
            padding: 5px 10px; /* Reduced padding */
            background-color: rgb(76, 112, 175);
            color: white;
            text-decoration: none;
            border-radius: 4px;
            text-align: center;
            font-size: 14px; /* Adjust font size */
        }
        .track-seats:hover {
            background-color: rgb(69, 84, 160);
        }
        /* Modal styles */
        .modal {
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            z-index: 1; /* Sit on top */
            left: 0;
            top: 0;
            width:  100%; /* Full width */
            height: 100%; /* Full height */
            overflow: auto; /* Enable scroll if needed */
            background-color: rgb(0,0,0); /* Fallback color */
            background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
        }
        .modal-content {
            background-color: #fefefe;
            margin: 15% auto; /* 15% from the top and centered */
            padding: 20px;
            border: 1px solid #888;
            width: 80%; /* Could be more or less, depending on screen size */
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h2>Admin Dashboard</h2>

    <div class="track-seats">
        <form method="POST" action="track_seats.php" style="display:inline;">
            <button type="submit">Track seats</button>
        </form>
    </div>

    <?php foreach ($applicationsBycourse as $course => $applications): ?>
        <h3>Course: <?php echo htmlspecialchars($course); ?></h3>
        <table>
            <tr>
                <th>Application ID</th>
                <th>Student Name</th>
                <th>Course</th>
                <th>Admission Type</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            
            <?php foreach ($applications as $application): ?>
                <tr>
                    <td><?php echo htmlspecialchars($application['application_id']); ?></td>
                    <td><?php echo htmlspecialchars($application['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($application['course']); ?></td>
                    <td><?php echo htmlspecialchars($application['admission_type']); ?></td>
                    <td><?php echo htmlspecialchars($application['status']); ?></td>
                    <td>
                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='application_id' value='<?php echo htmlspecialchars($application['application_id']); ?>'>
                            <button type='submit' name='action' value='accepted'>Accept</button>
                            <button type='submit' name='action' value='declined'>Decline</button>
                            <button type='submit' name='action' value='held'>Hold</button>
                        </form>
                        <form method='GET' action='view_application.php' style='display:inline;'>
                            <input type='hidden' name='application_id' value='<?php echo htmlspecialchars($application['application_id']); ?>'>
                            <button type='submit'>View Form</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <br>
    <?php endforeach; ?>

    <div class="logout">
        <form method="POST" action="logout.php" style="display:inline;">
            <button type="submit">Logout</button>
        </form>
    </div>

    <!-- Modal for notifications -->
    <div id="notificationModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <p id="notificationMessage"><?php echo htmlspecialchars($message); ?></p>
        </div>
    </div>

    <script>
        // Function to open the modal
        function openModal() {
            document.getElementById('notificationModal').style.display = "block";
        }

        // Function to close the modal
        function closeModal() {
            document.getElementById('notificationModal').style.display = "none";
        }

        // Open the modal if there is a message
        <?php if (!empty($message)): ?>
            openModal();
        <?php endif; ?>
    </script>
</body>
</html>