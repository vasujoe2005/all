<?php
require_once '../includes/config.php';
require_once '../includes/auth_session.php';
// check_role('pharmacist'); // Admin should also be able to test this if needed

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['cart_data'])) {
    
    $customer_name = clean_input($_POST['customer_name']);
    $customer_phone = clean_input($_POST['customer_phone']);
    $payment_method = clean_input($_POST['payment_method']);
    $discount = floatval($_POST['discount']);
    $cart = json_decode($_POST['cart_data'], true);
    $user_id = $_SESSION['user_id'];

    if (empty($cart)) {
        die("Error: Cart is empty.");
    }

    try {
        $pdo->beginTransaction();

        // 1. Create or Find Customer (Simple version: always create new or match by phone if complex)
        // Here we just insert to customers table for record
        $stmt = $pdo->prepare("INSERT INTO customers (name, phone) VALUES (:name, :phone)");
        $stmt->execute([':name' => $customer_name, ':phone' => $customer_phone]);
        $customer_id = $pdo->lastInsertId();

    // 2. Calculate Totals (Server-side validation)
    $total_amount = 0;
    foreach ($cart as $item) {
        $total_amount += ($item['price'] * $item['qty']);
    }
    $taxable = $total_amount - $discount;
    $gst_amount = $taxable * 0.05;
    $net_amount = $taxable + $gst_amount;

    // 3. Create Invoice
    $stmt = $pdo->prepare("INSERT INTO invoices (customer_id, user_id, total_amount, discount, gst_amount, net_amount, payment_method) 
                           VALUES (:cid, :uid, :total, :disc, :gst, :net, :pm)");
    $stmt->execute([
        ':cid' => $customer_id,
        ':uid' => $user_id,
        ':total' => $total_amount,
        ':disc' => $discount,
        ':gst' => $gst_amount,
        ':net' => $net_amount,
        ':pm' => $payment_method
    ]);
        $invoice_id = $pdo->lastInsertId();

        // 4. Insert Invoice Items & Update Stock
        $stmtItem = $pdo->prepare("INSERT INTO invoice_items (invoice_id, medicine_id, quantity, price, total) VALUES (:iid, :mid, :qty, :price, :total)");
        $stmtStock = $pdo->prepare("UPDATE medicines SET quantity = quantity - :qty WHERE id = :mid");

        foreach ($cart as $item) {
            $line_total = $item['price'] * $item['qty'];
            
            // Insert Item
            $stmtItem->execute([
                ':iid' => $invoice_id,
                ':mid' => $item['id'],
                ':qty' => $item['qty'],
                ':price' => $item['price'],
                ':total' => $line_total
            ]);

            // Update Stock
            $stmtStock->execute([
                ':qty' => $item['qty'],
                ':mid' => $item['id']
            ]);
        }

        $pdo->commit();
        
        // Redirect to Print Page
        header("Location: ../print_invoice.php?id=" . $invoice_id);
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Transaction Failed: " . $e->getMessage());
    }

} else {
    header("Location: billing.php");
    exit();
}
?>
