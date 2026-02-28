<?php
session_start();
require 'db.php';

if (!isset($_GET['order_id'])) {
    header("Location: index.php");
    exit();
}

$order_id = $_GET['order_id'];

// Fetch order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    // If no order is found, redirect to index
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Sports Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <style>
        /* Basic styling for the order confirmation */
        body {
            background-color: #fff5f0; /* Light coral background for the entire page */
            color: #333; /* Dark text color for readability */
            font-family: Arial, sans-serif; /* Set a default font */
        }

        header {
            background: #ff6f61; /* Coral background for header */
            color: white; /* White text color */
            padding: 20px 0; /* Padding for header */
            text-align: center; /* Center text in header */
        }

        h1, h2 {
            margin: 0;
            color: #fff; /* White color for headings */
        }

        .container {
            max-width: 800px; /* Limit the width of the container */
            margin: 20px auto; /* Center the container */
            padding: 20px; /* Padding inside the container */
            background: #ffffff; /* White background color */
            border-radius: 5px; /* Rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        .thank-you-message {
            font-weight: bold; /* Make the thank you message bold */
            margin-bottom: 20px; /* Space below the message */
            color: #333; /* Dark text color */
        }

        .button-container {
            text-align: center; /* Center buttons */
            margin-top: 20px; /* Space above buttons */
        }

        .button-container a {
            margin: 0 10px; /* Space between buttons */
            color: #fff; /* White text for buttons */
            text-decoration: none; /* Remove underline */
            padding: 10px 15px; /* Padding for buttons */
            border-radius: 4px; /* Rounded corners */
            background: #ff6f61; /* Coral background for buttons */
        }

        .button-container a:hover {
            background: #ff7043; /* Darker coral on hover */
        }

        ul {
            list-style-type: none; /* Remove bullet points */
            padding: 0; /* Remove padding */
            color: #333; /* Dark text color for list items */
            margin: 20px 0; /* Add margin to the list */
        }

        li {
            display: flex; /* Use flexbox for layout */
            justify-content: space-between; /* Space between item name and price */
            padding: 10px 0;
            border-bottom: 1px solid #ddd; /* Divider between items */
        }

        li:last-child {
            border-bottom: none; /* Remove border for the last item */
        }

        .item-price {
            font-weight: bold; /* Bold text for price */
            color: #ff6f61; /* Coral color for price */
        }

        .total-amount {
            font-size: 1.5em; /* Larger font size for total */
            font-weight: bold; /* Bold text for emphasis */
            margin-top: 20px; /* Space above total */
            text-align: right; /* Align total to the right */
            color: #ff6f61; /* Coral color for total */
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
        <h1>Order Confirmation</h1>
        <div class="button-container">
            <a href="index.php" class="btn">Home</a>
            <a href="cart.php" class="btn">View Cart</a>
            <a href="logout.php" class="btn">Logout</a>
        </div>
    </header>

    <main>
        <div class="container">
            <h2 class="thank-you-message">Thank you for your order!</h2>
            <p style="margin: 10px 0; text-align: left;">Your order ID is: <strong><?php echo htmlspecialchars($order['id']); ?></strong></p>
            <h3 style="margin: 10px 0; text-align: left;">Order Details:</h3>
            <ul>
                <?php foreach ($order_items as $item): ?>
                    <?php
                    $stmt = $pdo->prepare("SELECT name, price FROM products WHERE id = ?");
                    $stmt->execute([$item['product_id']]);
                    $product = $stmt->fetch();
                    ?>
                    <li style="color:rgb(0, 0, 0)">
                        <span><?php echo htmlspecialchars($product['name']); ?> (x<?php echo $item['quantity']; ?>)</span>
                        <span class="item-price" style="color:rgb(0, 0, 0)">₹<?php echo number_format($product['price'] * $item['quantity'], 2); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="total-amount" style="color:rgb(0, 0, 0)">Total Amount: ₹<?php echo number_format($order['total_amount'], 2); ?></div>
        </div>
    </main>

    <footer>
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
    </footer>
</body>
</html>