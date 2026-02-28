<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Report Form</title>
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
            border-radius: 0; /* No rounded corners for the main content */
            max-height: 100vh; /* Limit the height of the main content */
            overflow-y: auto; /* Allow scrolling if content exceeds height */
        }

        h1 {
            margin-top: 250px; /* Adds space below the heading */
            font-size: 2.5em; /* Increases the font size of the heading */
            color: #000000; /* Black color for the heading */
            text-align: center; /* Center the title */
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

        button {
            padding: 10px 15px; /* Padding for the button */
            background-color: #003366; /* Dark blue background for button */
            color: #ffffff; /* White text for button */
            border: none; /* No border for button */
            border-radius: 5px; /* Rounded corners for button */
            cursor: pointer; /* Pointer cursor on hover */
            transition: background-color 0.3s; /* Smooth transition for background color */
        }

        button:hover {
            background-color: rgba(0, 51, 102, 0.7); /* Changes background on hover */
        }

        a {
            margin-top: 20px; /* Space above the link */
            color: #003366; /* Dark blue color for the link */
            text-decoration: none ; /* Removes underline from link */
        }

        a:hover {
            text-decoration: underline; /* Underline on hover */
        }
    </style>
</head>
<body>
    <div class="brick-background"></div>
    <div class="main-content">
    <header>
        <h1>Report Form</h1>
    </header>
        <form action="submit_report.php" method="POST">
            <label for="user_name">Victim Name:</label>
            <input type="text" id="user_name" name="user_name" required>
            
            <label for="victim_phone">Victim Phone Number:</label>
            <input type="text" name="victim_phone" required>
            
            <label for="crime_type">Type of Crime:</label>
            <select id="crime_type" name="crime_type" required>
                <option value="">Select a crime type</option>
                <option value="Theft">Theft</option>
                <option value="Cyber Crime">Cyber Crime</option>
                <option value="Domestic Violence">Domestic Violence</option>
                <option value="Drug Dealing">Drug Dealing</option>
                <option value="Hit and Run">Hit and Run</option>
                <option value="Vandalism">Vandalism</option>
                <option value="Others">Others</option>
            </select>
            
            <label for="description">Description:</label>
            <textarea id="description" name="description" required></textarea>
            
            <label for="location">Location:</label>
            <input type="text" id="location" name="location" required>
            
            <label for="report_date">Report Date:</label>
            <input type="date" id="report_date" name="report_date" required>
            
            <label for="report_time">Report Time:</label>
            <input type="time" id="report_time" name="report_time" required>
            
            <button type="submit">Submit Report</button>
            <a href="index.php">Go back to home</a>
        </form>
    </div>
    <div class="brick-background"></div>
</body>
</html>