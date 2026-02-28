<?php
session_start();
require_once '../includes/config.php';

$action = $_POST['action'] ?? '';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($action == 'add') {
    $id = $_POST['id'];
    $qty = (int)$_POST['qty'];
    
    // Check stock
    $stmt = $pdo->prepare("SELECT * FROM medicines WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $medicine = $stmt->fetch();
    
    if ($medicine) {
        if ($medicine['quantity'] >= $qty) {
            // Check if already in cart
            $found = false;
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['id'] == $id) {
                    $item['qty'] += $qty; // Update qty
                    // Check limit again
                     if ($medicine['quantity'] < $item['qty']) {
                         $item['qty'] = $medicine['quantity']; // Cap at max
                     }
                    $found = true;
                    break;
                }
            }
            
            if (!$found) {
                $_SESSION['cart'][] = [
                    'id' => $medicine['id'],
                    'name' => $medicine['name'],
                    'price' => $medicine['price'],
                    'qty' => $qty,
                    'max' => $medicine['quantity']
                ];
            }
            echo json_encode(['status' => 'success', 'cart' => $_SESSION['cart']]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Insufficient stock']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Medicine not found']);
    }

} elseif ($action == 'remove') {
    $index = $_POST['index'];
    array_splice($_SESSION['cart'], $index, 1);
    echo json_encode(['status' => 'success', 'cart' => $_SESSION['cart']]);

} elseif ($action == 'clear') {
    $_SESSION['cart'] = [];
    echo json_encode(['status' => 'success']);
    
} elseif ($action == 'get') {
    echo json_encode(['status' => 'success', 'cart' => $_SESSION['cart']]);
}
?>
