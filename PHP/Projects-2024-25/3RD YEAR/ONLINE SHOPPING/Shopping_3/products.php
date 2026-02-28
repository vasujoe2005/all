<?php
session_start();
require 'db.php'; // Include the database connection

// Fetch all categories from the database
$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Grocery Store</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Basic styling for the header */
        header {
            text-align: center;
            padding: 20px;
            background-color: #4CAF50; /* Green background */
            color: white; /* White text */
        }

        nav ul {
            list-style-type: none; /* Remove bullet points */
            padding: 0; /* Remove padding */
            display: flex; /* Use flexbox for navigation */
            justify-content: center; /* Center the navigation items */
        }

        nav ul li {
            margin: 0 15px; /* Space between navigation items */
        }

        nav ul li a {
            text-decoration: none; /* Remove underline */
            color: white; /* White text color */
            padding: 10px 15px; /* Padding for buttons */
            border-radius: 5px; /* Rounded corners */
            transition: background-color 0.3s; /* Smooth transition */
        }

        nav ul li a:hover {
            background-color: #45a049; /* Darker green on hover */
        }

        .container {
            padding: 20px;
        }

        .categories {
            display: flex; /* Use flexbox for category layout */
            flex-wrap: wrap; /* Allow items to wrap to the next line */
            justify-content: space-between; /* Space between category items */
        }

        .category-block {
            background-color: #fff; /* White background for categories */
            border: 1px solid #ddd; /* Border around category */
            border-radius: 5px; /* Rounded corners */
            padding: 15px;
            text-align: center;
            width: calc(33.333% - 20px); /* Three items per row with gap */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Subtle shadow */
            margin-bottom: 20px; /* Space below each category */
            transition: transform 0.2s; /* Smooth transition for hover effect */
        }

        .category-block:hover {
            transform: scale(1.05); /* Slightly enlarge on hover */
        }

        .category-block img {
            width: 100%; /* Make the image responsive */
            height: auto; /* Maintain aspect ratio */
            border-radius: 5px; /* Rounded corners for images */
        }

        @media (max-width: 768px) {
            .category-block {
                width: calc(50% - 20px); /* Two items per row on smaller screens */
            }
        }

        @media (max-width: 480px) {
            .category-block {
                width: 100%; /* One item per row on very small screens */
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Product Categories</h1>
        <nav>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="cart.php">View Cart</a></li>
                <li><a href="profile.php">Profile</a></li> <!-- New Profile button -->
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container">
            <div class="categories">
                <?php foreach ($categories as $category): ?>
                    <div class="category-block">
                        <img src="<?php echo htmlspecialchars($category['image_path']); ?>" alt="<?php echo htmlspecialchars($category['name']); ?>"> <!-- Display category image -->
                        <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                        <a href="view_products.php?category_id=<?php echo $category['id']; ?>" class="btn">View Products</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Grocery Store. All rights reserved.</p>
    </footer>
</body>
</html>