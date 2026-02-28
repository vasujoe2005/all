<?php
include 'db.php';

// Fetch the count of reports for each crime type and the count of solved cases
$sql = "
    SELECT 
        crime_type, 
        COUNT(*) as report_count, 
        SUM(CASE WHEN suspect_found = 1 THEN 1 ELSE 0 END) as solved_count 
    FROM reports 
    GROUP BY crime_type 
    ORDER BY crime_type ASC
";
$stmt = $pdo->query($sql);
$crime_types = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Reports</title>
    <style>
        body {
            margin: 0; /* Removes default margin */
            padding: 0; /* Removes default padding */
            display: flex; /* Use flexbox for layout */
            height: 100vh; /* Full height of the viewport */
            background-color: #001f3f; /* Dark blue background for police theme */
        }

        .brick-background {
            flex: 2; /* Takes 1/12 of the screen on each side */
            background-color: #001f3f; /* Dark blue color for police theme */
        }

        .main-content {
            flex: 8; /* Takes 10/12 of the screen */
            background-color: rgb(189, 219, 255); /* Lighter navy blue for the main content */
            padding: 40px; /* Increased padding inside the container */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3); /* Adds a shadow effect */
            text-align: center; /* Centers text inside the container */
            display: flex; /* Use flexbox for centering */
            flex-direction: column; /* Align items in a column */
            justify-content: flex-start; /* Align content to the top */
            align-items: center; /* Center content horizontally */
            border-radius: 0; /* No rounded corners for the main content */
            max-height: 100vh; /* Limit the height of the main content */
            overflow-y: auto; /* Allow scrolling if content exceeds height */
        }

        h1 {
            margin-bottom: 20px; /* Adds space below the heading */
            font-size: 2.5em; /* Increases the font size of the heading */
            color: #003366; /* Dark blue color for the heading */
        }

        table {
            width: 100%; /* Full width of the table */
            max-width: 600px; /* Maximum width for the table */
            margin: 0 auto; /* Center the table */
            border-collapse: collapse; /* Collapse borders */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2); /* Shadow effect for the table */
            background-color: rgba(255, 255, 255, 0.9); /* Light background for the table */
        }

        th, td {
            padding: 12px; /* Padding for table cells */
            text-align: left; /* Align text to the left */
            border: 1px solid #ccc; /* Light border for table cells */
        }

        th {
            background-color: #003366; /* Dark blue background for header */
            color: white; /* White text for header */
        }

        tr:nth-child(even) {
            background-color: rgba(240, 240, 240, 0.8); /* Light gray background for even rows */
        }

        tr:hover {
            background-color: rgba(0, 51, 102, 0.1); /* Highlight row on hover */
        }

        a {
            margin-top: 20px; /* Space above the link */
            color: #003366; /* Dark blue color for the link */
            text-decoration: none; /* Removes underline from link */
            padding: 10px 15px; /* Adds padding to links */
            border: 1px solid #003366; /* Dark blue border around links */
            border-radius: 5px; /* Rounds the corners of the links */
            background-color: #ffffff; /* White background for links */
            transition: background-color 0.3s; /* Smooth transition for background color */
            display: inline-block; /* Makes the link behave like a block element */
        }

        a:hover {
            background-color: rgba(0, 51, 102, 0.1); /* Changes background on hover */
        }
    </style>
</head>
<body>
    <div class="brick-background"></div>
    <div class="main-content">
        <h1>Crime Reports Summary</h1>
        <table>
            <tr>
                <th>Crime Type</th>
                <th>Number of Reports</th>
                <th>Solved Cases</th> <!-- New column for solved cases -->
            </tr>
            <?php foreach ($crime_types as $crime): ?>
            <tr>
                <td><a href="category_details.php?crime_type=<?php echo urlencode($crime['crime_type']); ?>"><?php echo htmlspecialchars($crime['crime_type']); ?></a></td>
                <td style="color: #003366;"><?php echo htmlspecialchars($crime['report_count']); ?></td>
                <td style="color: #003366;"><?php echo htmlspecialchars($crime['solved_count']); ?></td> <!-- Display solved cases count -->
            </tr>
            <?php endforeach; ?>
        </table>
        <br>
        <a href="index.php">Go back to home</a>
    </div>
    <div class="brick-background"></div>
</body>
</html>