<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Book Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Added CSS for equal image sizes */
        body {
            background-color: #f5f5dc; /* Light beige background for the entire page */
            color: #333; /* Default text color */
            font-family: 'Georgia', serif; /* Set a default font for a more literary feel */
            margin: 0; /* Remove default margin */
            padding: 0; /* Remove default padding */
        }

        header {
            background-color: #8B4513; /* SaddleBrown for header */
            color: #fff; /* White text color */
            padding: 20px; /* Padding for header */
            text-align: center; /* Center text in header */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
        }

        .button-container {
            margin-top: 10px; /* Space above buttons */
        }

        .btn {
            background-color: #8B4513; /* SaddleBrown for buttons */
            color: #fff; /* White text color */
            padding: 10px 20px; /* Padding for buttons */
            border: none; /* Remove border */
            border-radius: 5px; /* Rounded corners */
            text-decoration: none; /* Remove underline */
            transition: background-color 0.3s, transform 0.3s; /* Smooth transition */
            margin: 0 5px; /* Space between buttons */
            font-size: 16px; /* Increase font size */
        }

        .btn:hover {
            background-color: #A0522D; /* Sienna on hover */
            transform: scale(1.05); /* Slightly enlarge button on hover */
        }

        main {
            text-align: center; /* Center align main content */
            padding: 20px; /* Padding for main content */
        }

        .description {
            margin: 20px 0; /* Add some margin for spacing */
            font-size: 1.2em; /* Increase font size for description */
            color: #5B3A29; /* Darker brown for description text */
            line-height: 1.5; /* Increase line height for better readability */
            max-width: 600px; /* Limit the width for better layout */
            margin-left: auto; /* Center the description */
            margin-right: auto; /* Center the description */
            padding: 0 20px; /* Add some padding for mobile responsiveness */
        }

        .image-gallery {
            display: flex; /* Use flexbox for horizontal alignment */
            justify-content: center; /* Center the images horizontally */
            flex-wrap: wrap; /* Allow wrapping if necessary */
            gap: 20px; /* Space between images */
        }

        .image-gallery img {
            width: 300px; /* Set a larger fixed width */
            height: 300px; /* Set a larger fixed height */
            object-fit: cover; /* Maintain aspect ratio */
            border-radius: 10px; /* Rounded corners for images */
            transition: transform 0.3s, box-shadow 0.3s; /* Smooth transition for hover effect */
        }

        .image-gallery img:hover {
            transform: scale(1.1); /* Enlarge image on hover */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2); /* Add shadow on hover */
        }

        .main-heading {
            font-size: 2.5em; /* Increase font size for the heading */
            color: #8B4513; /* SaddleBrown for the heading */
            margin-bottom: 10px; /* Space below the heading */
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2); /* Subtle shadow for depth */
            font-weight: bold; /* Make the heading bold */
        }

        footer {
            background-color: #8B4513; /* Darker brown for footer */
            color: #fff ; /* White text color */
            text-align: center; /* Center text in footer */
            padding: 10px; /* Padding for footer */
            position: relative; /* Positioning for footer */
            bottom: 0; /* Stick to the bottom */
            width: 100%; /* Full width */
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
        }
    </style>
</head>
<body>
   <header>
        <h1>JACSI Book Store</h1> <!-- Updated header title -->
        <div class="button-container">
            <a href="login.php" class="btn btn-secondary">Login</a>
        </div>
    </header>

    <main>
        <div class="container">
            <h2 class="main-heading">Explore Our Collection of Books!</h2> <!-- Updated heading -->
            <p class="description">Dive into the world of literature with our extensive collection of books. Shop now and enrich your reading experience!</p>    
            <div class="image-gallery">
                <img src="images/img1.jpg" alt="Book 1"> <!-- Updated image source -->
                <img src="images/img2.jpg" alt="Book 2"> <!-- Updated image source -->
                <img src="images/img3.jpg" alt="Book 3"> <!-- Updated image source -->
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Contact Us</h5>
                    <p>Email: info@jacsibookstore.com</p> <!-- Updated email -->
                    <p>Phone: +91 9865324710</p>
                </div>
                <div class="col-md-6">
                    <h5>Address</h5>
                    <p>Main Street</p> <!-- Updated address -->
                    <p>City, 123456</p> <!-- Updated address -->
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>