<?php
session_start();
require 'db.php'; // Include the database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

// Get the order ID from the query parameter
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// Fetch order details
$stmt = $pdo->prepare("
    SELECT oi.quantity, p.name AS product_name, o.total_amount, o.created_at 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    JOIN orders o ON oi.order_id = o.id 
    WHERE o.id = ? AND o.user_id = ?
");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order_details = $stmt->fetchAll();

if (!$order_details) {
    // If no order details found, redirect or show an error
    header("Location: profile.php"); // Redirect to profile if order not found
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Grocery Store</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Basic styling for the order details page */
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
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #ddd;
        }
    </style>
</head>
<body>
    <header>
        <h1>Order Details</h1>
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
            <h2>Order ID: <?php echo htmlspecialchars($order_id); ?></h2>
            <table>
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_details as $detail): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($detail['product_name']); ?></td>
                            <td><?php echo htmlspecialchars($detail['quantity']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p><strong>Total Amount:</strong> <?php echo htmlspecialchars(number_format($order_details[0]['total_amount'], 2)); ?></p>
            <p><strong>Purchase Date:</strong> <?php echo htmlspecialchars(date('Y-m-d H:i:s', strtotime($order_details[0]['created_at']))); ?></p>
        </div>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Grocery Store. All rights reserved.</p>
    </footer>
</body>
</html>