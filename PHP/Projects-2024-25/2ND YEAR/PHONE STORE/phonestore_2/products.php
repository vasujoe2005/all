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
    <title>Categories - Phone Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Basic styling for the header */
        header {
            text-align: center;
            padding: 20px;
            background-color: rgb(68, 131, 199); /* Dark blue background */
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
            background-color: #0056b3; /* Darker blue on hover */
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

        .btn {
            display: inline-block; /* Make the link a block element */
            background-color: rgb(68, 131, 199); /* Blue background for buttons */
            color: white; /* White text color */
            padding: 10px 15px; /* Padding for buttons */
            border-radius: 5px; /* Rounded corners */
            text-decoration: none; /* Remove underline */
            transition: background-color 0.3s; /* Smooth transition */
            margin-top: 10px; /* Space above button */
        }

        .btn:hover {
            background-color: #0056b3; /* Darker blue on hover */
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

        footer {
            background-color:rgb(68, 131, 199); /* Darker blue for footer */
            color: #fff; /* White text color */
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
        <h1>Phone Categories</h1>
        <div class="button-container">
            <a href="index.php" class="btn btn-primary">Home</a>
            <a href="cart.php" class="btn btn-primary">View Cart</a>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="categories">
                <?php foreach ($categories as $category): ?>
                    <div class="category-block">
                        <img src="<?php echo htmlspecialchars($category['image_path']); ?>" alt="<?php echo htmlspecialchars($category['name']); ?>"> <!-- Display category image -->
                        <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                        <a href="view_products.php?category_id=<?php echo $category['id']; ?>" class="btn">View Phones</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Contact Us</h5>
                    <p>Email: info@jacsimobiles.com</p>
                    <p>Phone: +91 9865324710</p>
                </div>
                <div class="col-md-6">
                    <h5>Address</h5>
                    <p>South Car Street</p>
                    <p>Tiruchendur, 628215</p>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

</body>
</html>