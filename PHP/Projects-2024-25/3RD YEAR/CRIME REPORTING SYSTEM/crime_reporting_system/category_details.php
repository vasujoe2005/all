<?php
include 'db.php';

// Check if the crime type is provided
if (isset($_GET['crime_type'])) {
    $crime_type = $_GET['crime_type'];

    // Fetch reports for the selected crime type
    $sql = "SELECT * FROM reports WHERE crime_type = ? ORDER BY report_time ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$crime_type]);
    $reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    echo "No crime type provided.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title><?php echo htmlspecialchars($crime_type); ?> Cases</title>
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
            margin-top: 150px; /* Adds space below the heading */
            font-size: 2.5em; /* Increases the font size of the heading */
            color: #003366; /* Dark blue color for the heading */
        }

        table {
            width: 100%; /* Full width of the table */
            border-collapse: collapse; /* Collapse borders */
            margin: 20px 0; /* Space above and below the table */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2); /* Shadow effect for the table */
            background-color: rgba(255, 255, 255, 0.9); /* Light background for the table */
        }

        th, td {
            padding: 12px; /* Padding for table cells */
            text-align: left; /* Align text to the left */
            border: 1px solid #003366; /* Dark blue border for table cells */
        }

        th {
            background-color: #003366; /* Dark blue background for header */
            color: white; /* White text for header */
        }

        tr.red {
            background-color: rgb(251, 113, 113); /* Red background for rows where suspect not found */
        }

        tr.green {
            background-color: rgb(125, 249, 125); /* Green background for rows where suspect found */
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
        <div class="container">
            <h1><?php echo htmlspecialchars($crime_type); ?> Cases</h1>

            <?php if (count($reports) > 0): ?>
                <table>
                    <tr>
                        <th>Victim Name</th>
                        <th>Report Time</th>
                        <th>Status</th>
                        <th>Action</th>
                        <th>View Case</th>
                    </tr>
                    <?php foreach ($reports as $report): ?>
                        <tr class="<?php echo $report['suspect_found'] ? 'green' : 'red'; ?>">
                            <td style="color:rgb(0, 0, 0);"><?php echo htmlspecialchars($report['user_name']); ?></td>
                            <td style="color:rgb(0, 0, 0);"><?php echo htmlspecialchars($report['report_time']); ?></td>
                            <td style="color:rgb(0, 0, 0);"><?php echo $report['suspect_found'] ? 'Suspect Found' : 'Suspect Not Found'; ?></td>
                            <td>
                                <?php if (!$report['suspect_found']): ?>
                                    <a href="update_case.php?id=<?php echo $report['id']; ?>">Update Case</a>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="view_case.php?id=<?php echo $report['id']; ?>">View Case</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>No reports found for this category.</p>
            <?php endif; ?>

            <br>
            <a href="view_reports.php">Back to Reports</a>
            <br>
            <a href="index.php">Go back to home</a>
        </div>
    </div>
    <div class="brick-background"></div>
</body>
</html>