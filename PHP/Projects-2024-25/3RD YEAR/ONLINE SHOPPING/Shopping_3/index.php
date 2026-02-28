<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Grocery Store</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Added CSS for equal image sizes */
        .image-gallery {
            display: flex; /* Use flexbox for horizontal alignment */
            justify-content: center; /* Center the images horizontally */
            flex-wrap: wrap; /* Allow wrapping if necessary */
        }
        .image-gallery img {
            width: 200px; /* Set a fixed width */
            height: 200px; /* Set a fixed height */
            object-fit: cover; /* Maintain aspect ratio */
            margin: 5px; /* Add some spacing between images */
        }
        h2,p{
            color: #fff;
        }
        /* Centering the description text */
        .description {
            text-align: center; /* Center align the text */
            margin: 20px 0; /* Add some margin for spacing */
        }
    </style>
</head>
<body>
   <header>
        <h1>Online Shopping System</h1>
        <div class="button-container">
            <a href="products.php" class="btn">View Products</a>
            <a href="login.php" class="btn">Login/Signup</a>
        </div>
    </header>

    <main>
        <div class="container">
            <h2>Discover Your Grocery Paradise!</h2>
            <p class="description">Unleash your culinary creativity with our fresh, handpicked ingredients. Shop now and elevate your meals!</p>
            <div class="image-gallery">
                <img src="images/index1.jpg" alt="Fruits and Vegetables">
                <img src="images/index2.jpg" alt="Meats">
                <img src="images/index3.jpg" alt="Fresh Juice">
                <img src="images/index4.jpg" alt="Spices">
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Grocery Store. All rights reserved.</p>
    </footer>
</body>
</html>