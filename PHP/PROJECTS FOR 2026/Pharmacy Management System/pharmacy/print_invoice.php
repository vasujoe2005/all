<?php
require_once 'includes/config.php';
require_once 'includes/auth_session.php';

if (!isset($_GET['id'])) {
    die("Invalid Invoice ID");
}

$id = $_GET['id'];

// Fetch Invoice Details
$stmt = $pdo->prepare("SELECT i.*, c.name as customer_name, c.phone, u.username as pharmacist 
                       FROM invoices i 
                       LEFT JOIN customers c ON i.customer_id = c.id 
                       LEFT JOIN users u ON i.user_id = u.id 
                       WHERE i.id = :id");
$stmt->execute([':id' => $id]);
$invoice = $stmt->fetch();

if (!$invoice) {
    die("Invoice not found.");
}

// Fetch Items
$stmt = $pdo->prepare("SELECT ii.*, m.name as medicine_name 
                       FROM invoice_items ii 
                       LEFT JOIN medicines m ON ii.medicine_id = m.id 
                       WHERE ii.invoice_id = :id");
$stmt->execute([':id' => $id]);
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo $id; ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; background: #eee; padding: 20px; }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            font-size: 16px;
            line-height: 24px;
            background: #fff;
            color: #555;
        }
        .invoice-box table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; }
        .invoice-box table td { padding: 5px; vertical-align: top; }
        .invoice-box table tr td:nth-child(2) { text-align: right; }
        .invoice-box table tr.top table td { padding-bottom: 20px; }
        .invoice-box table tr.heading td { background: #eee; border-bottom: 1px solid #ddd; font-weight: bold; }
        .invoice-box table tr.item td { border-bottom: 1px solid #eee; }
        .invoice-box table tr.total td:nth-child(2) { border-top: 2px solid #eee; font-weight: bold; }
        .text-center { text-align: center; }
        
        @media print {
            .no-print { display: none; }
            body { background: #fff; }
            .invoice-box { box-shadow: none; border: none; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #6366f1; color: white; border: none; border-radius: 5px;">Print Invoice</button>
        <a href="pharmacist/billing.php" style="margin-left: 10px; text-decoration: none; color: #6366f1;">Back to Billing</a>
    </div>

    <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr class="top">
                <td colspan="4">
                    <table>
                        <tr>
                            <td class="title">
                                <h2 style="margin: 0; color: #333;">PHARMACY</h2>
                            </td>
                            <td>
                                Invoice #: <?php echo $invoice['id']; ?><br>
                                Date: <?php echo date("F d, Y", strtotime($invoice['created_at'])); ?><br>
                                Time: <?php echo date("h:i A", strtotime($invoice['created_at'])); ?>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="information">
                <td colspan="4">
                    <table>
                        <tr>
                            <td>
                                <b>Bill To:</b><br>
                                <?php echo htmlspecialchars($invoice['customer_name']); ?><br>
                                <?php echo htmlspecialchars($invoice['phone']); ?>
                            </td>
                            <td>
                                <b>Served By:</b><br>
                                <?php echo htmlspecialchars($invoice['pharmacist']); ?><br>
                                Location: Main Branch
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="heading">
                <td>Item</td>
                <td style="text-align: center;">Price</td>
                <td style="text-align: center;">Qty</td>
                <td>Total</td>
            </tr>

            <?php foreach($items as $item): ?>
            <tr class="item">
                <td><?php echo htmlspecialchars($item['medicine_name']); ?></td>
                <td style="text-align: center;"><?php echo format_currency($item['price']); ?></td>
                <td style="text-align: center;"><?php echo $item['quantity']; ?></td>
                <td><?php echo format_currency($item['total']); ?></td>
            </tr>
            <?php endforeach; ?>

            <tr class="total">
                <td colspan="3"></td>
                <td>
                    Subtotal: <?php echo format_currency($invoice['total_amount']); ?><br>
                    Discount: -<?php echo format_currency($invoice['discount']); ?><br>
                    GST (5%): <?php echo format_currency($invoice['gst_amount']); ?><br>
                    <b>Net Total: <?php echo format_currency($invoice['net_amount']); ?></b>
                </td>
            </tr>
        </table>
        
        <div style="margin-top: 30px; text-align: center; font-size: 12px; color: #777;">
            <p>Thank you for your business!</p>
            <p>Get Well Soon.</p>
        </div>
    </div>
</body>
</html>
