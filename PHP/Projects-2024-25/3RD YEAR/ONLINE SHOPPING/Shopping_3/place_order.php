<?php
session_start();
require 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Please log in to place an order.";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // Assuming user_id is stored in session

// Validate user_id exists in users table
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE id = ?");
$stmt->execute([$user_id]);
if ($stmt->fetchColumn() == 0) {
    $_SESSION['error_message'] = "Invalid user. Please log in again.";
    header("Location: login.php");
    exit();
}

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$total_amount = 0;

// Calculate total amount and check stock
foreach ($_SESSION['cart'] as $product_id => $quantity) {
    $stmt = $pdo->prepare("SELECT price, stock_amount, name FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    // Check if there is enough stock
    if ($product['stock_amount'] < $quantity) {
        echo "Insufficient stock for product: " . htmlspecialchars($product['name']);
        exit();
    }

    $total_amount += $product['price'] * $quantity;
}

// Calculate points earned (0.12% of total amount)
$points_earned = $total_amount * 0.012; // 0.12% as a decimal

// Insert order into database
try {
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, points_earned) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $total_amount, $points_earned]); // Include points_earned
    $order_id = $pdo->lastInsertId();

    // Insert order items into database and update stock
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$order_id, $product_id, $quantity]);

        // Update stock amount
        $stmt = $pdo->prepare("UPDATE products SET stock_amount = stock_amount - ? WHERE id = ?");
        $stmt->execute([$quantity, $product_id]);
    }

    // Update user's points in the users table
    $stmt = $pdo->prepare("UPDATE users SET points = points + ? WHERE id = ?");
    $stmt->execute([$points_earned, $user_id]);

    // Clear the cart
    unset($_SESSION['cart']);

    // Redirect to order confirmation
    header("Location: order_confirmation.php?order_id=" . $order_id);
    exit();
} catch (PDOException $e) {
    // Handle the error
    echo "Error: " . $e->getMessage();
    exit();
}
?>