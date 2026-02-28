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
    <title>Update Case</title>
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
            background-image: url('https://www.shutterstock.com/shutterstock/videos/1055978897/thumb/1.jpg?ip=x480'); /* Replace with your brick image */
            background-size: cover; /* Ensures the image covers the entire area */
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
            max-height: 100vh; /* Limit the height of the main content */
            overflow-y: auto; /* Allow scrolling if content exceeds height */
        }

        h1 {
            margin-bottom: 30px; /* Adds space below the heading */
            font-size: 2.5em; /* Increases the font size of the heading */
            color: #333; /* Dark gray color for the heading */
        }

        form {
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

        label {
            margin: 10px 0 5px; /* Space around labels */
            font-weight: bold; /* Bold labels */
            text-align: left; /* Align labels to the left */
            color: #000000; /* Black color for labels */
        }

        input, select, textarea {
            padding: 10px; /* Padding inside input fields */
            margin-bottom: 15px; /* Space below input fields */
            border: 1px solid #ccc; /* Light border for input fields */
            border-radius: 5px; /* Rounded corners for input fields */
            width: 100%; /* Full width of input fields */
            box-sizing: border-box; /* Include padding and border in element's total width */
        }

        input[type="submit"] {
            padding: 10px 15px; /* Padding for the button */
            background-color: #003366; /* Dark blue background for button */
            color: #ffffff; /* White text for button */
            border: none; /* No border for button */
            border-radius: 5px; /* Rounded corners for button */
            cursor: pointer; /* Pointer cursor on hover */
            transition: background-color 0.3s; /* Smooth transition for background color */
        }

        input[type="submit"]:hover {
            background-color: rgba(0, 51, 102, 0.7); /* Changes background on hover */
        }

        a {
            margin-top: 20px; /* Space above the link */
            color: #003366; /* Dark blue color for the link */
            text-decoration: none; /* Removes underline from link */
        }

        a:hover {
            text-decoration: underline; /* Underline on hover */
        }
    </style>
</head>
<body>
    <div class="brick-background"></div>
    <div class="main-content">
        <h1> Update Case for <?php echo htmlspecialchars($report['user_name']); ?></h1>
        <form action="process_update.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $report['id']; ?>">
            <label for="suspect_name">Suspect Name:</label>
            <input type="text" name="suspect_name" required>
            <label for="suspect_age">Suspect Age:</label>
            <input type="number" name="suspect_age" required>
            <label for="suspect_address">Suspect Address:</label>
            <input type="text" name="suspect_address" required>
            <label for="suspect_phone">Suspect Phone Number:</label>
            <input type="text" name="suspect_phone" required>
            <label for="action_taken">Action Taken:</label>
            <textarea name="action_taken" required></textarea>
            <input type="submit" value="Update Case">
        </form>
        <a href="category_details.php?crime_type=<?php echo urlencode($report['crime_type']); ?>">Back to Case Details</a>
    </div>
    <div class="brick-background"></div>
</body>
</html>