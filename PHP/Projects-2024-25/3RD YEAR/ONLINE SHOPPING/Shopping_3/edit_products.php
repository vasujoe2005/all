<?php
session_start();
require 'db.php'; // Include the database connection

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'shopkeeper') {
    header("Location: index.php"); // Redirect to home if not logged in or not an admin
    exit();
}

// Check if the category_id is set in the URL
if (!isset($_GET['category_id'])) {
    header("Location: a_products.php"); // Redirect to products page if no category is specified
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

if (!$category) {
    header("Location: products.php"); // Redirect if the category does not exist
    exit();
}

// Handle form submission for updating product details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $new_price = $_POST['price'];
    $new_stock = $_POST['stock'];

    // Update the product in the database
    $stmt = $pdo->prepare("UPDATE products SET price = ?, stock_amount = ? WHERE id = ?");
    $stmt->execute([$new_price, $new_stock, $product_id]);

    // Redirect to the same page to see the updated information
    header("Location: edit_products.php?category_id=" . $category_id . "&success=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Products - <?php echo htmlspecialchars($category['name']); ?> - Grocery Store</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Basic styling for the header */
        header {
            text-align: center;
            padding: 20px;
            background-color: #4CAF50; /* Green background */
            color: white; /* White text */
        }

        .button-container {
            margin: 10px 0; /* Space above and below buttons */
        }

        .button-container a {
            margin: 0 10px; /* Space between buttons */
            color: white; /* White text for buttons */
            text-decoration: none; /* Remove underline */
            padding: 10px 15px; /* Padding for buttons */
            border-radius: 5px; /* Rounded corners */
            background-color: #4CAF50; /* Green background */
            transition: background-color 0.3s; /* Smooth transition */
        }

        .button-container a:hover {
            background-color: #45a049; /* Darker green on hover */
        }

        .success-message-container {
            text-align: center; /* Center the text */
            margin-bottom: 20px; /* Space below the message */
        }

        .success-message {
            color: white; /* White text color */
            background-color:rgb(255, 255, 255); /* Green background for visibility */
            padding: 10px; /* Padding around the text */
            border-radius: 5px; /* Rounded corners */
            display: inline-block; /* Make the background fit the text */
        }

        .success-message {
            color: green;
            margin-bottom: 20px;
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
        <h1>Edit Products in <?php echo htmlspecialchars($category['name']); ?></h1>
        <div class="button-container">
            <a href="index.php">Home</a>
            <a href="shopkeeper_dashboard.php">Add Product</a>
            <a href="logout.php">Logout</a>
        </div>
    </header>

    <main>
        <div class="container">
            <?php if (isset($_GET['success'])): ?>
                <div class="success-message-container">
                    <p class="success-message" >Product updated successfully!</p>
                </div>
            <?php endif; ?>

            <div class="products">
                <?php foreach ($products as $product): ?>
                    <div class="product-item">
                        <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                        <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>"> <!-- Display product image -->
                        <form method="POST" action="edit_products.php?category_id=<?php echo $category_id; ?>">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <label for="price_<?php echo $product['id']; ?>">Price:</label>
                            <input type="number" name="price" id="price_<?php echo $product['id']; ?>" value="<?php echo htmlspecialchars($product['price']); ?>" step="0.01" min="0" required>
                            
                            <label for="stock_<?php echo $product['id']; ?>">Stock:</label>
                            <input type="number" name="stock" id="stock_<?php echo $product['id']; ?>" value="<?php echo htmlspecialchars($product['stock_amount']); ?>" min="0" required>
                            
                            <button type="submit">Update</button>
                        </form>
                    </div>
                <?php endforeach; ?>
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