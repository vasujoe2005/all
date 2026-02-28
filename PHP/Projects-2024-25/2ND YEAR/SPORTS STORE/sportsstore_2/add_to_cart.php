<?php
session_start();

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) { // Assuming 'user_id' is set when the user logs in
    // Redirect to login page
    header("Location: login.php"); // Change 'login.php' to your actual login page
    exit();
}

// Check if product_id and quantity are set
if (isset($_POST['product_id']) && isset($_POST['quantity'])) {
    $product_id = $_POST['product_id'];
    $quantity = (int)$_POST['quantity'];

    // Validate quantity to ensure it's a positive number
    if ($quantity > 0) {
        // Add to cart
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity; // Increase quantity if already in cart
        } else {
            $_SESSION['cart'][$product_id] = $quantity; // Add new product to cart
        }
    } else {
        // Optionally handle invalid quantity (e.g., show an error message)
        // For now, we will just ignore invalid quantities
    }
}

// Redirect back to the previous page
header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>