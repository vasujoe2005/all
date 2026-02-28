<?php
session_start();
require 'db.php';

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$user_id = $_SESSION['user_id']; // Assuming user_id is stored in session
$total_amount = 0;

// Calculate total amount and check stock
foreach ($_SESSION['cart'] as $product_id => $quantity) {
    $stmt = $pdo->prepare("SELECT name, price, stock_amount FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    // Check if there is enough stock
    if ($product['stock_amount'] < $quantity) {
        echo "Insufficient stock for product: " . htmlspecialchars($product['name']);
        exit();
    }

    $total_amount += $product['price'] * $quantity; // Calculate total amount
}

// Insert order into database
$stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
$stmt->execute([$user_id, $total_amount]);
$order_id = $pdo->lastInsertId(); // Get the last inserted order ID

// Insert order items into database and update stock
foreach ($_SESSION['cart'] as $product_id => $quantity) {
    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
    $stmt->execute([$order_id, $product_id, $quantity]);

    // Update stock amount
    $stmt = $pdo->prepare("UPDATE products SET stock_amount = stock_amount - ? WHERE id = ?");
    $stmt->execute([$quantity, $product_id]);
}

// Clear the cart
unset($_SESSION['cart']);

// Redirect to order confirmation
header("Location: order_confirmation.php?order_id=" . $order_id);
exit();
?>