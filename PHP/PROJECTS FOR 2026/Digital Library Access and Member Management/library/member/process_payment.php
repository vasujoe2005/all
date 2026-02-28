<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireLogin();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay_fine'])) {
    $user = getUserById($pdo, $_SESSION['user_id']);

    if ($user['fine_amount'] > 0 && $user['fine_status'] === 'unpaid') {
        $pdo->beginTransaction();
        try {
            // Set user's fine status to paid (keep fine_amount for history)
            $stmt = $pdo->prepare("UPDATE users SET fine_status = 'paid' WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);

            $pdo->commit();
            $message = "Payment submitted successfully! Your fine has been marked as paid.";
        } catch (Exception $e) {
            $pdo->rollBack();
            $message = "Error processing payment.";
        }
    } else {
        $message = "No unpaid fines found.";
    }
}

// Redirect back to pay_fine page with message
header('Location: pay_fine.php?message=' . urlencode($message));
exit();
?>
