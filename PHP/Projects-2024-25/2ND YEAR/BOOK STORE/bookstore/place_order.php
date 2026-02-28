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
foreach ($_SESSION['cart'] as $book_id => $quantity) { // Changed from book_id to book_id
    $stmt = $pdo->prepare("SELECT title, price, stock_amount FROM books WHERE id = ?"); // Changed table name from products to books
    $stmt->execute([$book_id]);
    $book = $stmt->fetch();

    // Check if there is enough stock
    if ($book['stock_amount'] < $quantity) {
        echo "Insufficient stock for book: " . htmlspecialchars($book['title']); // Changed from product to book
        exit();
    }

    $total_amount += $book['price'] * $quantity;
}

// Insert order into database
$stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
$stmt->execute([$user_id, $total_amount]);
$order_id = $pdo->lastInsertId();

// Insert order items into database and update stock
foreach ($_SESSION['cart'] as $book_id => $quantity) { // Changed from book_id to book_id
    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, book_id, quantity) VALUES (?, ?, ?)"); // Changed book_id to book_id
    $stmt->execute([$order_id, $book_id, $quantity]);

    // Update stock amount
    $stmt = $pdo->prepare("UPDATE books SET stock_amount = stock_amount - ? WHERE id = ?"); // Changed table name from products to books
    $stmt->execute([$quantity, $book_id]);
}

// Clear the cart
unset($_SESSION['cart']);

// Redirect to order confirmation
header("Location: order_confirmation.php?order_id=" . $order_id);
exit();
?>