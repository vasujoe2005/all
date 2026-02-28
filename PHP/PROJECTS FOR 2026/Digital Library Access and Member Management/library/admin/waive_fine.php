<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireLogin();
requireAdmin();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $user_id = (int)$_POST['user_id'];

    // Get user details
    $user = getUserById($pdo, $user_id);
    if ($user && $user['fine_amount'] > 0 && $user['fine_status'] === 'unpaid') {
        $pdo->beginTransaction();
        try {
            // Set user's fine status to paid (keep fine_amount for history)
            $stmt = $pdo->prepare("UPDATE users SET fine_status = 'paid' WHERE id = ?");
            $stmt->execute([$user_id]);

            $pdo->commit();
            $message = "Payment confirmed successfully for user: " . htmlspecialchars($user['username']);
        } catch (Exception $e) {
            $pdo->rollBack();
            $message = "Error confirming payment.";
        }
    } else {
        $message = "Invalid user or no unpaid fine to confirm.";
    }
}

// Redirect back to reports page with message
header('Location: reports.php?message=' . urlencode($message));
exit();
?>
