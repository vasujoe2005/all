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
    <title>Your Cart - Grocery Store</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Basic styling for the cart */
        .cart {
            margin: 20px auto;
            max-width: 800px; /* Limit the width of the cart */
            border: 1px solid #ddd; /* Border around the cart */
            border-radius: 5px; /* Rounded corners */
            padding: 20px; /* Padding inside the cart */
            background-color: #f9f9f9; /* Light background color */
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
            color: #333; /* Darker color for price */
        }

        .total {
            font-size: 1.5em; /* Larger font size for total */
            font-weight: bold; /* Bold text for emphasis */
            margin-top: 20px; /* Space above total */
            text-align: right; /* Align total to the right */
        }

        .button-container {
            text-align: center; /* Center buttons */
            margin-top: 20px; /* Space above buttons */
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
                <a href="profile.php" class="btn">Profile</a> <!-- New Profile button -->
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
                        $total += $product['price'] * $quantity;
                        ?>
                        <div class="cart-item">
                            <h4><?php echo htmlspecialchars($product['name']); ?> (x<?php echo $quantity; ?>)</h4>
                            <p>Price: ₹<?php echo number_format($product['price'], 2); ?></p>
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
            <p>&copy; <?php echo date("Y"); ?> Grocery Store. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>