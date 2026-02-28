<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Admission System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('https://jacsipoly.com/images/collentrance.jpg');
            background-size: cover; /* Cover the entire background */
            background-position: center; /* Center the background image */
            background-repeat: no-repeat; /* Prevent the background from repeating */
            background-attachment: fixed; /* Keep the background fixed during scrolling */
            margin: 0;
            padding: 0; /* Remove default padding */
            display: flex; /* Use flexbox for layout */
            flex-direction: column; /* Stack children vertically */
            align-items: center; /* Center horizontally */
        }
        .container {
            max-width: 600px;
            background: rgba(255, 255, 255, 0.9); /* Slightly transparent white background */
            padding: 40px; /* Increased padding for a taller container */
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center; /* Center text inside the container */
            margin-top: 20px; /* Add some space from the top */
            z-index: 1; /* Ensure the container is above the background */
        }
        h1 {
            color: #333;
            background-color: rgba(255, 255, 255, 0.8); /* Optional: Add a white background with transparency for better readability */
            padding: 10px;
            border-radius: 8px;
        }
        a {
            display: inline-block;
            margin: 10px;
            padding: 10px 15px;
            background-color: rgb(76, 112, 175);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        a:hover {
            background-color: rgb(69, 84, 160);
        }
        .logo-container {
            position: absolute; /* Position the logo container absolutely */
            top: 20px; /* Distance from the top */
            right: 20px; /* Distance from the right */
            background: rgba(255, 255, 255, 0.7); /* Transparent white background */
            padding: 10px; /* Padding around the logo */
            border-radius: 8px; /* Rounded corners */
            z-index: 2; /* Ensure the logo is above the background */
        }
        .logo-container img {
            max-height: 140px; /* Limit the height of the logo */
        }
        .image-container {
            position: absolute; /* Position the image container absolutely */
            right: 0; /* Align to the right */
            top: 50%; /* Center vertically */
            transform: translateY(-50%); /* Adjust for vertical centering */
            z-index: 0; /* Ensure the image is behind the container */
        }
        .image-container img {
            max-height: 80vh; /* Limit the height of the image */
            border-radius: 8px; /* Optional: Add rounded corners to the image */
        }
    </style>
</head>
<body>

<div class="logo-container">
    <img src="https://jacsipoly.com/logo.gif" alt="College Logo"> <!-- Replace with your logo URL -->
</div>

<div class="container">
    <h1>JACSI POLYTECHNIC COLLEGE Admission System</h1>
    <a href="register.php">Register</a>
    <a href="login.php">Login</a>
</div>



</body>
</html>