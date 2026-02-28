<?php
include 'db.php';

// Check if the case ID is provided
if (isset($_GET['id'])) {
    $case_id = $_GET['id'];

    // Fetch the report details for the case
    $sql = "SELECT * FROM reports WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$case_id]);
    $report = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if the report exists
    if (!$report) {
        echo "Report not found.";
        exit;
    }
} else {
    echo "No case ID provided.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Case Details</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your external CSS file -->
    <style>
        body {
            margin: 0; /* Removes default margin */
            padding: 0; /* Removes default padding */
            display: flex; /* Use flexbox for layout */
            height: 100vh; /* Full height of the viewport */
        }

        .brick-background {
            flex: 2; /* Takes 1/12 of the screen on each side */
            background-image: url('https://www.shutterstock.com/shutterstock/videos/1055978897/thumb/1.jpg?ip=x480'); /* Background image */
            background-size: cover; /* Ensures the image covers the entire background */
            background-position: center; /* Centers the background image */
        }

        .main-content {
            flex: 8; /* Takes 10/12 of the screen */
            background-color: rgb(249, 203, 203); /* Pale pink background */
            padding: 20px; /* Adjusted padding inside the container */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3); /* Adds a shadow effect */
            text-align: center; /* Centers text inside the container */
            display: flex; /* Use flexbox for centering */
            flex-direction: column; /* Align items in a column */
            justify-content: center; /* Center content vertically */
            align-items: center; /* Center content horizontally */
            border-radius: 0; /* No rounded corners for the main content */
            max-height: 100vh; /* Limit the height of the main content */
            overflow-y: auto; /* Allow scrolling if content exceeds height */
        }
        .container {
            display: flex; /* Use flexbox for form layout */
            flex-direction: column; /* Align items in a column */
            width: 100%; /* Full width of the container */
            max-width: 600px; /* Maximum width for the form */
            margin: 0 auto; /* Center the form */
            background-color: rgba(255, 255, 255, 0.9); /* Light background for the form */
            padding: 20px; /* Padding inside the form */
            border-radius: 0; /* No rounded corners for the form */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2); /* Shadow effect for the form */
        }

        h1 {
            margin-top: 250px; /* Adds space below the heading */
            font-size: 2.5em; /* Increases the font size of the heading */
            color: #003366; /* Dark blue color for the heading */
        }

        p {
            margin: 10px 0;
            text-align: left; /* Adds space between paragraphs */
        }

        a {
            color: #003366; /* Dark blue color for links */
            text-decoration: none; /* Removes underline from links */
            padding: 10px 15px; /* Adds padding to links */
            border: 1px solid #003366; /* Dark blue border around links */
            border-radius: 5px; /* Rounds the corners of the links */
            background-color: #ffffff; /* White background for links */
            transition: background-color 0.3s; /* Smooth transition for background color */
            display: inline-block; /* Makes the link behave like a block element */
            margin-top: 10px; /* Adds space above the links */
        }

        a:hover {
            background-color: rgba(0, 51, 102, 0.1); /* Changes background on hover */
        }
    </style>
</head>
<body>
    <div class="brick-background"></div>
    <div class="main-content">
        <div class="container" style="color:rgb(0, 0, 0);">
            <h1>Case Details for <?php echo htmlspecialchars($report['user_name']); ?></h1>
            <p><strong>Victim Name:</strong> <?php echo htmlspecialchars($report['user_name']); ?></p>
            <p><strong>Victim Phone:</strong> <?php echo htmlspecialchars($report['victim_phone']); ?></p>
            <p><strong>Crime Type:</strong> <?php echo htmlspecialchars($report['crime_type']); ?></p>
            <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($report['description'])); ?></p>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($report['location']); ?></p>
            <p><strong>Report Time:</strong > <?php echo htmlspecialchars($report['report_time']); ?></p>
            <p><strong>Suspect Name:</strong> <?php echo htmlspecialchars($report['suspect_name'] ?? 'N/A'); ?></p>
            <p><strong>Suspect Age:</strong> <?php echo htmlspecialchars($report['suspect_age'] ?? 'N/A'); ?></p>
            <p><strong>Suspect Address:</strong> <?php echo htmlspecialchars($report['suspect_address'] ?? 'N/A'); ?></p>
            <p><strong>Suspect Phone:</strong> <?php echo htmlspecialchars($report['suspect_phone'] ?? 'N/A'); ?></p>
            <p><strong>Action Taken:</strong> <?php echo nl2br(htmlspecialchars($report['action_taken'] ?? 'N/A')); ?></p>
            <p><strong>Suspect Found:</strong> <?php echo $report['suspect_found'] ? 'Yes' : 'No'; ?></p>

            <br>
            <a href="category_details.php?crime_type=<?php echo urlencode($report['crime_type']); ?>">Back to <?php echo htmlspecialchars($report['crime_type']); ?> Cases</a>
            <br>
            <a href="view_reports.php">Back to Reports</a>
            <br>
            <a href="index.php">Go back to home</a>
        </div>
    </div>
    <div class="brick-background"></div>
</body>
</html>