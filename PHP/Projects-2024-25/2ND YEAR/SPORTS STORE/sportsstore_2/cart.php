<?php
session_start();
require 'db.php';

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - Sports Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <style>
        /* Basic styling for the cart */
        body {
            background-color: #fff5f0; /* Light coral background for the entire page */
            color: #333; /* Default text color */
            font-family: Arial, sans-serif; /* Set a default font */
        }

        header {
            background-color: #ff6f61; /* Coral color for header */
            color: white; /* White text color */
            padding: 20px 0; /* Padding for header */
            text-align: center; /* Center text in header */
        }

        .cart {
            margin: 20px auto;
            max-width: 800px; /* Limit the width of the cart */
            border: 1px solid #ff6f61; /* Coral border around the cart */
            border-radius: 5px; /* Rounded corners */
            padding: 20px; /* Padding inside the cart */
            background-color: #ffffff; /* White background for the cart */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        .cart-item {
            display: flex; /* Use flexbox for item layout */
            justify-content: space-between; /* Space between item name and price */
            align-items: center; /* Center items vertically */
            padding: 10px 0; /* Padding for each item */
            border-bottom: 1px solid #ddd; /* Divider between items */
        }

        .cart-item:last-child {
            border-bottom: none; /* Remove border for the last item */
        }

        .cart-item h4 {
            margin: 0; /* Remove default margin */
            font-size: 1.2em; /* Increase font size */
        }

        .cart-item p {
            margin: 0; /* Remove default margin */
            font-size: 1em; /* Font size for price */
            color: #ff6f61; /* Coral color for price */
        }

        .total {
            font-size: 1.5em; /* Larger font size for total */
            font-weight: bold; /* Bold text for emphasis */
            margin-top: 20px; /* Space above total */
            text-align: right; /* Align total to the right */
            color: #ff6f61; /* Coral color for total */
        }

        .button-container {
            text-align: center; /* Center buttons */
            margin-top: 20px; /* Space above buttons */
        }

        .btn {
            background-color: #ff6f61; /* Coral background for buttons */
            color: #fff; /* White text color */
            padding: 10px 15px; /* Padding for buttons */
            border: none; /* Remove border */
            border-radius: 5px; /* Rounded corners */
            text-decoration: none; /* Remove underline */
            transition: background-color 0.3s; /* Smooth transition */
        }

        .btn:hover {
            background-color: #ff7043; /* Darker coral on hover */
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
        <div class="container">
            <h1>Your Cart</h1>
            <div class="button-container">
                <a href="index.php" class="btn">Home</a>
                <a href="products.php" class="btn">View Products</a>
                <a href="logout.php" class="btn">Logout</a>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="cart">
                <?php if (empty($_SESSION['cart'])): ?>
                    <p>Your cart is empty.</p>
                <?php else: ?>
                    <?php foreach ($_SESSION['cart'] as $product_id => $quantity): ?>
                        <?php
                        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                        $stmt->execute([$product_id]);
                        $product = $stmt->fetch();
                        $item_total = $product['price'] * $quantity; // Calculate total for this item
                        $total += $item_total; // Add item total to overall total
                        ?>
                        <div class="cart-item">
                            <h4><?php echo htmlspecialchars($product['name']); ?> (x<?php echo $quantity; ?>)</h4>
                            <p>Price: ₹<?php echo number_format($item_total, 2); ?></p> <!-- Display item total -->
                        </div>
                    <?php endforeach; ?>
                    <div class="total">Total: ₹<?php echo number_format($total, 2); ?></div>
                    <div class="button-container">
                        <form method="POST" action="place_order.php">
                            <button type="submit" class="btn">Place Order</button>
                        </form>
                    </div>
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
</body>
</html>