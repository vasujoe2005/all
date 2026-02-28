<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Police Complaint System</title>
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
            background-color:rgb(189, 219, 255); /* Lighter navy blue for the main content */
            padding: 30px; /* Adds padding inside the container */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3); /* Adds a shadow effect */
            text-align: center; /* Centers text inside the container */
            display: flex; /* Use flexbox for centering */
            flex-direction: column; /* Align items in a column */
            justify-content: center; /* Center content vertically */
            align-items: center; /* Center content horizontally */
        }

        h1 {
            margin-bottom: 30px; /* Adds space below the heading */
            font-size: 2.5em; /* Increases the font size of the heading */
            color: #ffffff; /* White color for the heading */
        }

        nav ul {
            list-style-type: none; /* Removes bullet points from the list */
            padding: 0; /* Removes default padding */
        }

        nav ul li {
            margin: 15px 0; /* Adds space between navigation items */
        }

        nav a {
            color: #ffffff; /* Sets link color to white */
            text-decoration: none; /* Removes underline from links */
            padding: 10px 15px; /* Adds padding to links */
            border: 1px solid #003366; /* Dark blue border around links */
            border-radius: 5px; /* Rounds the corners of the links */
            background-color: #003366; /* Dark blue background for buttons */
            transition: background-color 0.3s; /* Smooth transition for background color */
            display: inline-block; /* Makes the link behave like a block element */
        }

        nav a:hover {
            background-color: rgba(0, 51, 102, 0.7); /* Changes background on hover */
        }

        .logo {
            margin-bottom: 20px; /* Space below the logo */
            width: 150px; /* Set the width of the logo */
            height: auto; /* Maintain aspect ratio */
        }
    </style>
    <script>
        function promptForPassword() {
            const password = prompt("Please enter the password to view reports:");
            const correctPassword = "admin"; // Set your desired password here

            if (password === correctPassword) {
                window.location.href = "view_reports.php"; // Redirect to view reports page
            } else {
                alert("Incorrect password. Access denied.");
            }
        }
    </script>
</head>
<body>
    <div class="brick-background"></div>
    <div class="main-content">
        <img src="police.jpg"Police Logo" class="logo"> <!-- Police logo -->
        <h1>Police Complaint System</h1>
        <nav>
            <ul>
                <li><a href="report.php">Report a Crime</a></li>
                <li><a href="#" onclick="promptForPassword()">View Reports</a></li> <!-- Call the password prompt function -->
            </ul>
        </nav>
    </div>
    <div class="brick-background"></div>
</body>
</html>