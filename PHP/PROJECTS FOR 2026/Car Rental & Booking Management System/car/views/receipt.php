<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Receipt - Car Rental & Booking Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(to right, #24243e, #302b63, #0f0c29);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            color: #333;
        }
        .receipt-container {
            max-width: 800px;
            width: 100%;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
        }
        .header {
            border-bottom: 2px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 24px;
            font-weight: 700;
            color: #333;
        }
        .company-info {
            text-align: right;
            color: #666;
            font-size: 14px;
        }
        .receipt-title {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 700;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }
        .info-group h5 {
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
            margin-bottom: 10px;
            font-weight: 600;
        }
        .info-group p {
            font-size: 16px;
            font-weight: 500;
            margin: 0;
            color: #333;
        }
        .details-table {
            width: 100%;
            margin-bottom: 30px;
            border-collapse: collapse;
        }
        .details-table th {
            text-align: left;
            padding: 15px;
            background: #f8f9fa;
            color: #666;
            font-weight: 600;
            border-bottom: 1px solid #ddd;
        }
        .details-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        .total-section {
            text-align: right;
            border-top: 2px solid #eee;
            padding-top: 20px;
        }
        .total-row {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 10px;
        }
        .total-label {
            margin-right: 20px;
            color: #666;
        }
        .total-amount {
            font-size: 24px;
            font-weight: 700;
            color: #4361ee;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            color: #999;
            font-size: 14px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        .btn-custom {
            background: linear-gradient(135deg, #4361ee 0%, #4cc9f0 100%);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
                display: block;
            }
            .receipt-container {
                box-shadow: none;
                padding: 0;
                margin: 0;
                max-width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="header">
            <div class="logo">Car Rental & Booking Management System</div>
            <div class="company-info">
                123 Rental Street<br>
                Cityville, ST 12345<br>
                support@carrental.com<br>
                +1 (555) 123-4567
            </div>
        </div>

        <h2 class="receipt-title">Booking Receipt</h2>

        <div class="info-grid">
            <div class="info-group">
                <h5>Information</h5>
                <p>Booking ID: #<?php echo str_pad($booking->id, 6, '0', STR_PAD_LEFT); ?></p>
                <p>Date: <?php echo date('F j, Y', strtotime($booking->created_at)); ?></p>
                <p>Status: <span class="badge bg-<?php echo $booking->status == 'confirmed' ? 'success' : 'warning'; ?> text-white"><?php echo ucfirst($booking->status); ?></span></p>
            </div>
            <div class="info-group">
                <h5>Customer</h5>
                <p><?php echo isset($_SESSION['user_name']) ? $_SESSION['name'] : 'Customer'; // Used session name directly as it might be 'name' or from booking obj ?></p>
                <p><?php echo isset($_SESSION['user_email']) ? $_SESSION['email'] : ''; ?></p>
            </div>
        </div>

        <table class="details-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Dates</th>
                    <th>Days</th>
                    <th>Price/Day</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong><?php 
                            echo isset($booking->car_details) ? htmlspecialchars($booking->car_details) : 'Car ID: ' . $booking->car_id;
                        ?></strong>
                    </td>
                    <td><?php echo date('M j', strtotime($booking->start_date)) . ' - ' . date('M j, Y', strtotime($booking->end_date)); ?></td>
                    <td><?php echo $booking->total_days; ?></td>
                    <td>
                        <?php 
                            if ($booking->total_days > 0) {
                                $price_per_day = $booking->total_price / $booking->total_days;
                                echo '₹' . number_format($price_per_day, 2); 
                            } else {
                                echo 'N/A';
                            }
                        ?>
                    </td>
                    <td>₹<?php echo number_format($booking->total_price, 2); ?></td>
                </tr>
            </tbody>
        </table>

        <div class="total-section">
            <div class="total-row">
                <span class="total-label">Subtotal:</span>
                <span>₹<?php echo number_format($booking->total_price, 2); ?></span>
            </div>
            <div class="total-row">
                <span class="total-label">Tax (0%):</span>
                <span>₹0.00</span>
            </div>
            <div class="total-row">
                <span class="total-label">Total Amount:</span>
                <span class="total-amount">₹<?php echo number_format($booking->total_price, 2); ?></span>
            </div>
        </div>

        <div class="footer">
            <p>Thank you for choosing Car Rental & Booking Management System! We hope you enjoy your ride.</p>
            <p>For any questions, please contact our support team.</p>
        </div>

        <div class="text-center no-print mt-4">
            <button onclick="window.print()" class="btn-custom me-2">Download / Print Receipt</button>
            <a href="index.php?page=dashboard" class="btn btn-secondary rounded-pill px-4">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
