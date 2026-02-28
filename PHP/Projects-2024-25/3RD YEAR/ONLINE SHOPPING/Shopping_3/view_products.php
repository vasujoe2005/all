<?php
session_start();
require 'db.php';

if (!isset($_GET['category_id'])) {
    header("Location: products.php");
    exit();
}

$category_id = $_GET['category_id'];

// Fetch products for the selected category
$stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ?");
$stmt->execute([$category_id]);
$products = $stmt->fetchAll();

// Fetch category name for display
$stmt = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
$stmt->execute([$category_id]);
$category = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($category['name']); ?> - Grocery Store</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Additional styles for navigation and product layout */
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
            color: #fff; /* White text color */
            background-color: #4CAF50; /* Green background */
            padding: 10px 15px; /* Padding for buttons */
            border-radius: 5px; /* Rounded corners */
            transition: background-color 0.3s; /* Smooth transition */
        }

        nav ul li a:hover {
            background-color: #45a049; /* Darker green on hover */
        }

        .products {
            display: flex; /* Use flexbox for product layout */
            flex-wrap: wrap; /* Allow items to wrap to the next line */
            justify-content: space-between; /* Space between product items */
        }

        .product-item {
            background-color: #f9f9f9; /* Light background color */
            border: 1px solid #ddd; /* Border around the product */
            border-radius: 5px; /* Rounded corners */
            padding: 15px; /* Padding inside the product block */
            width: calc(33.333% - 20px); /* Three items per row with gap */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Subtle shadow */
            margin-bottom: 20px; /* Space below each product */
            text-align: center; /* Center text */
        }

        .product-item img {
            width: 150px; /* Fixed width for product images */
            height: auto; /* Maintain aspect ratio */
        }

        @media (max-width: 768px) {
            .product-item {
                width: calc(50% - 20px); /* Two items per row on smaller screens */
            }
        }

        @media (max-width: 480px) {
            .product-item {
                width: 100%; /* One item per row on very small screens */
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1><?php echo htmlspecialchars($category['name']); ?></h1>
            <nav>
                <ul>
                    <li><a href="products.php">Categories</a></li>
                    <li><a href="cart.php">View Cart</a></li>
                    <li><a href="profile.php">Profile</a></li> <!-- New Profile button -->
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="products">
                <?php if (empty($products)): ?>
                    <p>No products found in this category.</p>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <div class="product-item">
                            <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                            <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>"> <!-- Display product image -->
                            <p><?php echo htmlspecialchars($product['description']); ?></p>
                            <p>Price: ₹<?php echo number_format($product['price'], 2); ?></p>
                            <p>Stock: <?php echo htmlspecialchars($product['stock_amount']); ?></p>
                            <p>Expiration Date: <?php echo htmlspecialchars(date("F j, Y", strtotime($product['expiration_date']))); ?></p> 
                            <form method="POST" action="add_to_cart.php">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="number" name="quantity" value="1" min="1" max="<?php echo htmlspecialchars($product['stock_amount']); ?>" required>
                                <button type="submit" class="btn">Add to Cart</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> Grocery Store. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>