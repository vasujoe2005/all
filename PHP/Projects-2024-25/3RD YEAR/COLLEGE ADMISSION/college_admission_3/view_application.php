<!-- view_application.php -->
<?php
session_start();
require 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Check if application_id is set in the GET request
if (!isset($_GET['application_id'])) {
    echo "No application ID provided.";
    exit();
}

$applicationId = $_GET['application_id'];

// Fetch the application details
$stmt = $conn->prepare("SELECT * FROM applications WHERE id = ?");
$stmt->bind_param("i", $applicationId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Application not found.";
    exit();
}

$application = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Application</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        .application-details {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1, h2 {
            text-align: center;
            color: #333;
        }
        label {
            display: block;
            margin: 10px 0 5px;
        }
        .form-section {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .inline {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }
        .inline div {
            flex: 1; /* Allow the input fields to grow */
            min-width: 0; /* Prevent overflow */
        }
        .action-buttons {
            text-align: center;
            margin-top: 20px;
        }
        .action-buttons button {
            background-color: rgb(76, 112, 175);
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            margin: 0 5px;
        }
        .action-buttons button:hover {
            background-color: rgb(69, 84, 160);
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: rgb(76, 112, 175);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
        }
        .back-link:hover {
            background: rgb(69, 84, 160);
        }
    </style>
</head>
<body>
    <h1>Application Details</h1>
    <div class="application-details">
        <div class="form-section">
            <h2>Personal Details</h2>
            <label>Full Name:</label>
            <p><?php echo htmlspecialchars($application['full_name']); ?></p>

            <div class="inline">
                <div>
                    <label>Date of Birth:</label>
                    <p><?php echo htmlspecialchars($application['dob']); ?></p>
                </div>
                <div>
                    <label>Gender:</label>
                    <p><?php echo htmlspecialchars($application['gender']); ?></p>
                </div>
            </div>

            <div class="inline">
                <div>
                    <label>Phone Number:</label>
                    <p><?php echo htmlspecialchars($application['phone']); ?></p>
                </div>
                <div>
                    <label>Email:</label>
                    <p><?php echo htmlspecialchars($application['email']); ?></p>
                </div>
            </div>

            <label>Aadhaar Number:</label>
            <p><?php echo htmlspecialchars($application['aadhaar_number']); ?></p>

            <label>Permanent Address:</label>
            <p><?php echo nl2br(htmlspecialchars($application['permanent_address'])); ?></p>

            <label>Selected Course:</label>
            <p><?php echo htmlspecialchars($application['course']); ?></p>
        </div>

        <div class="form-section">
            <h2>Parent Details</h2>
            <div class="inline">
                <div>
                    <label>Father's Name:</label>
                    <p><?php echo htmlspecialchars($application['father_name']); ?></p>
                </div>
                <div>
                    <label>Mother's Name:</label>
                    <p><?php echo htmlspecialchars($application['mother_name']); ?></p>
                </div>
            </div>

            <label>Guardian's Name (if applicable):</label>
            <p><?php echo htmlspecialchars($application['guardian_name']); ?></p>

            <div class="inline">
                <div>
                    <label>Father's Phone Number:</label>
                    <p><?php echo htmlspecialchars($application['father_phone']); ?></p>
                </div>
                <div>
                    <label>Mother's Phone Number:</label>
                    <p><?php echo htmlspecialchars($application['mother_phone']); ?></p>
                </div>
            </div>

            <label>Guardian's Phone Number:</label>
            <p><?php echo htmlspecialchars($application['guardian_phone']); ?></p>
        </div>

        <div class="form-section">
            <h2>Education Details</h2>
            <label>School Name:</label>
            <p><?php echo htmlspecialchars($application['school_name']); ?></p>

            <label>School Address:</label>
            <p><?php echo nl2br(htmlspecialchars($application['school_address'])); ?></p>

            <div class="inline">
                <div>
                    <label>Cutoff Percentage:</label>
                    <p><?php echo htmlspecialchars($application['cutoff_percentage']); ?></p>
                </div>
                <div>
                    <label>Marks in Physics:</label>
                    <p><?php echo htmlspecialchars($application['marks_physics']); ?></p>
                </div>
            </div>

            <div class="inline">
                <div>
                    <label>Marks in Chemistry:</label>
                    <p><?php echo htmlspecialchars($application['marks_chemistry']); ?></p>
                </div>
                <div>
                    <label>Marks in Mathematics:</label>
                    <p><?php echo htmlspecialchars($application['marks_mathematics']); ?></p>
                </div>
            </div>

            <div class="inline">
                <div>
                    <label>SSLC Percentage:</label>
                    <p><?php echo htmlspecialchars($application['sslc_percentage']); ?></p>
                </div>
                <div>
                    <label>HSE Percentage:</label>
                    <p><?php echo htmlspecialchars($application['hse_percentage']); ?></p>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2>Miscellaneous</h2>
            <div class="inline">
                <div>
                    <label>Community:</label>
                    <p><?php echo htmlspecialchars($application['community']); ?></p>
                </div>
                <div>
                    <label>Nationality:</label>
                    <p><?php echo htmlspecialchars($application['nationality']); ?></p>
                </div>
            </div>

            <label>Disability:</label>
            <p><?php echo htmlspecialchars($application['disability']); ?></p>

            <div class="inline">
                <div>
                    <label>Type of Admission Quota:</label>
                    <p><?php echo htmlspecialchars($application['admission_quota']); ?></p>
                </div>
                <div>
                    <label>Availability of Scholarship:</label>
                    <p><?php echo htmlspecialchars($application['scholarship_availability']); ?></p>
                </div>
            </div>

            <label>Scholarship ID (if applicable):</label>
            <p><?php echo htmlspecialchars($application['scholarship_id']); ?></p>
        </div>

        <h3>Actions</h3>
        <div class="action-buttons">
            <form method="POST" action="admin_dashboard.php" style="display:inline;">
                <input type="hidden" name="application_id" value="<?php echo htmlspecialchars($application['id']); ?>">
                <button type="submit" name="action" value="accepted">Accept</button>
                <button type="submit" name="action" value="declined">Decline</button>
                <button type="submit" name="action" value="held">Hold</button>
            </form>
        </div>
        <br>
        <a class="back-link" href="admin_dashboard.php">Back to Admin Dashboard</a>
    </div>
</body>
</html>