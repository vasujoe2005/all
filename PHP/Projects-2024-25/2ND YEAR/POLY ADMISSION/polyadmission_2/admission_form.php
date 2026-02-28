<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require 'db.php';

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch courses and their available seats from the database
$courses = [];
$sql = "
    SELECT c.course_name, 
           c.available_seats AS total_available_seats
    FROM courses c
"; // Adjust the query as per your table structure
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row; // Store each course in the array
    }
}

$conn->close(); // Close the database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Form</title>
    <style>
        /* Your existing styles */
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        form {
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
        input, select, textarea {
            width: calc(100% - 16px);
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: rgb(76, 112, 175);
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: rgb(69, 84, 160);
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
        .inline input, .inline select {
            flex: 1; /* Allow the input fields to grow */
            min-width: 0; /* Prevent overflow */
        }
        .inline div {
            flex: 0 0 48%; /* Set each box to occupy 48% of the container */
        }
    </style>
</head>
<body>
    <h1>Admission Form</h1>
    <form method="POST" action="submit_application.php" enctype="multipart/form-data">
        
        <div class="form-section">
            <h2>Personal Details</h2>
            <label for="full_name">Full Name:</label>
            <input type="text" name="full_name" required>

            <div class="inline">
                <div>
                    <label for="dob">Date of Birth:</label>
                    <input type="date" name="dob" required>
                </div>
                <div>
                    <label for="gender">Gender:</label>
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>

            <div class="inline">
                <div>
                    <label for="phone">Phone Number:</label>
                    <input type="text" name="phone" required>
                </div>
                <div>
                    <label for="email">Email:</label>
                    <input type="email" name="email" required>
                </div>
            </div>

            <label for="aadhaar_number">Aadhaar Number:</label>
            <input type="text" name="aadhaar_number" required>

            <label for="permanent_address">Permanent Address:</label>
            <textarea name="permanent_address" required></textarea>

            <label for="admission_type">Select Admission Type:</label>
            <select name="admission_type" required>
                <option value="">Select Admission Type</option>
                <option value="1st_year">1st Year Admission</option>
                <option value="lateral_entry">Lateral Entry</option>
            </select>

            <label for="course">Select Course:</label>
            <select name="course" required>
                <option value="">Select a course</option>
                <?php foreach ($courses as $course): ?>
                    <option value="<?php echo htmlspecialchars($course['course_name']); ?>">
                        <?php 
                            // Display the available seats in the desired format
                            echo htmlspecialchars($course['course_name']) . " (Available Seats: " . htmlspecialchars($course['total_available_seats']) . ")";
                        ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-section">
            <h2>Parent Details</h2>
            <div class="inline">
                <div>
                    <label for="father_name">Father's Name:</label>
                    <input type="text" name="father_name" required>
                </div>
                <div>
                    <label for="mother_name">Mother's Name:</label>
                    <input type="text" name="mother_name" required>
                </div>
            </div>

            <label for="guardian_name">Guardian's Name (if applicable):</label>
            <input type="text" name="guardian_name">

            <div class="inline">
                <div>
                    <label for="father_phone">Father's Phone Number:</label>
                    <input type="text" name="father_phone" required>
                </div>
                <div>
                    <label for="mother_phone">Mother's Phone Number:</label>
                    <input type="text" name="mother_phone" required>
                </div>
            </div>

            <label for="guardian_phone">Guardian's Phone Number:</label>
            <input type="text" name="guardian_phone">
        </div>

        <div class="form-section">
            <h2>Education Details</h2>
            <label for="school_name">School Name:</label>
            <input type="text" name="school_name" required>

            <label for="school_address">School Address:</label>
            <textarea name="school_address" required></textarea>

            <div class="inline">
                <div>
                    <label for="cutoff_percentage">Cutoff Percentage:</label>
                    <input type="number" name="cutoff_percentage" step="0.01" required>
                </div>
                <div>
                    <label for="marks_physics">Marks in Physics:</label>
                    <input type="number" name="marks_physics" required>
                </div>
            </div>

            <div class="inline">
                <div>
                    <label for="marks_chemistry">Marks in Chemistry:</label>
                    <input type="number" name="marks_chemistry" required>
                </div>
                <div>
                    <label for="marks_mathematics">Marks in Mathematics:</label>
                    <input type="number" name="marks_mathematics" required>
                </div>
            </div>

            <div class="inline">
                <div>
                    <label for="sslc_percentage">SSLC Percentage:</label>
                    <input type="number" name="sslc_percentage" step="0.01" required>
                </div>
                <div>
                    <label for="hse_percentage">HSE Percentage:</label>
                    <input type="number" name="hse_percentage" step="0.01" required>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2>Miscellaneous</h2>
            <div class="inline">
                <div>
                    <label for="community">Community:</label>
                    <input type="text" name="community" required>
                </div>
                <div>
                    <label for="nationality">Nationality:</label>
                    <input type="text" name="nationality" required>
                </div>
            </div>

            <label for="disability">Disability:</label>
            <input type="text" name="disability">

            <div class="inline">
                <div>
                    <label for="admission_quota">Type of Admission Quota:</label>
                    <select name="admission_quota" required>
                        <option value="">Select Quota</option>
                        <option value="management_quota">Management Quota</option>
                        <option value="government_quota">Government Quota</option>
                        <option value="sports_quota">Sports Quota</option>
                        <option value="other_state_quota">Other State Quota</option>
                        <option value="nri_quota">NRI Quota</option>
                    </select>
                </div>
                <div>
                    <label for="scholarship_availability">Availability of Scholarship:</label>
                    <select name="scholarship_availability" required>
                        <option value="">Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>

            <label for="scholarship_id">Scholarship ID (if applicable):</label>
            <input type="text" name="scholarship_id">
        </div>

        <input type="submit" value="Submit Application">
    </form>
</body>
</html>