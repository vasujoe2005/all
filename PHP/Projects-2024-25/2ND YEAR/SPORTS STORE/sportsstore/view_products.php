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
    <title><?php echo htmlspecialchars($category['name']); ?> - Sports Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Basic styling for the body */
        body {
            background-color: #fff5f0; /* Light coral background for the entire page */
            font-family: Arial, sans-serif; /* Set a default font */
        }

        header {
            background-color: #ff6f61; /* Coral color for header */
            color: white; /* White text color */
            padding: 20px 0; /* Padding for header */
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
            color: #fff; /* White text color */
            background-color: #ff6f61; /* Coral background */
            padding: 10px 15px; /* Padding for buttons */
            border-radius: 5px; /* Rounded corners */
            transition: background-color 0.3s; /* Smooth transition */
        }

        nav ul li a:hover {
            background-color: #ff7043; /* Darker coral on hover */
        }

        .products {
            display: flex; /* Use flexbox for product layout */
            flex-wrap: wrap; /* Allow items to wrap to the next line */
            justify-content: space-between; /* Space between product items */
            margin: 20px; /* Margin around products */
        }

        .product-item {
            background-color: #ffffff; /* White background color */
            border: 1px solid #ddd; /* Light gray border around product */
            border-radius: 5px; /* Rounded corners */
            padding: 15px; /* Padding inside the product block */
            width: calc(45% - 20px); /* Three items per row with gap */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Subtle shadow */
            margin-bottom: 20px; /* Space below each product */
            text-align: center; /* Center text */
            transition: transform 0.2s; /* Smooth transition for hover effect */
        }

        .product-item img {
            width: 150px; /* Fixed width for product images */
            height: auto; /* Maintain aspect ratio */
        }

        .product-item h4 {
            color: #ff6f61; /* Coral color for product names */
        }

        .product-item p {
            color: #333; /* Darker text for product details */
        }

        .product-item button {
            background-color: #ff6f61; /* Coral background for button */
            color: white; /* White text color */
            border: none; /* Remove border */
            border-radius: 5px; /* Rounded corners */
            padding: 10px; /* Padding for button */
            cursor: pointer; /* Pointer cursor on hover */
            transition: background-color 0.3s; /* Smooth transition */
        }

        .product-item button:hover {
            background-color: #ff7043; /* Darker coral on hover */
        }

        @media (max-width: 768px) {
            .product-item {
                width: calc(50% - 20px); /* Two items per row on smaller screens */
            }
        }

        @media (max-width: 480px) {
            .product-item {
                width : 100%; /* One item per row on very small screens */
            }
        }

        footer {
            background-color: #ff6f61; /* Coral background for footer */
            color: #fff; /* White text color */
            text-align: center; /* Center text in footer */
            padding: 10px; /* Padding for footer */
            position: relative; /* Positioning for footer */
            bottom: 0; /* Stick to the bottom */
            width: 100%; /* Full width */
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
        }

        footer .row {
            display: flex; /* Use flexbox for the footer */
            justify-content: space-between; /* Space between the two columns */
            align-items: center; /* Center items vertically */
        }

        footer .col-md-6 {
            flex: 1; /* Allow columns to grow equally */
            margin: 0 10px; /* Add some margin between columns */
        }
    </style>
</head>
<body>
    <header>
            <h1><?php echo htmlspecialchars($category['name']); ?></h1>
        <div class="container">
            <nav>
                <ul>
                    <li><a href="products.php">Categories</a></li>
                    <li><a href="cart.php">View Cart</a></li>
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
                            <p style="margin: 20px;">Price: ₹<?php echo number_format($product['price'], 2); ?><?p>
                            <p style="margin: -20px;">Stock: <?php echo htmlspecialchars($product['stock_amount']); ?></p>
                            <form method="POST" action="add_to_cart.php" style="margin: 30px;">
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
            <div class="row d-flex justify-content-between">
                <div class="col-md-6">
                    <h5>Contact Us</h5>
                    <p>Email: info@sportsstore.com</p>
                    <p>Phone: +91 9865324710</p>
                </div>
                <div class="col-md-6">
                    <h5>Address</h5>
                    <p>123 Sports Lane</p>
                    <p>City, State, 123456</p>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>