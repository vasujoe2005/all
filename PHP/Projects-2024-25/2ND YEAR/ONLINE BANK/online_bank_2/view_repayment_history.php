<?php
session_start();
require_once 'config.php';

// Ensure only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['account_number'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$loan_id = $_GET['loan_id'] ?? null;

if ($loan_id) {
    // Fetch repayment history for the specific loan
    $repayment_details_query = "SELECT 
        t.transaction_id, 
        u.name AS borrower_name, 
        t.amount AS payment_amount, 
        t.transaction_date
    FROM transactions t
    JOIN loans l ON t.user_id = l.user_id
    JOIN users u ON t.user_id = u.user_id
    WHERE l.loan_id = ? AND t.type = 'LOAN_PAYMENT'
    ORDER BY t.transaction_date DESC";
    
    $stmt = $conn->prepare($repayment_details_query);
    $stmt->bind_param("i", $loan_id);
    $stmt->execute();
    $repayment_details_result = $stmt->get_result();
} else {
    // Handle case where loan_id is not provided
    header("Location: admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Repayment History Details</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1a1a2e; /* Dark blue background */
            color: #eaeaea; /* Light text color */
        }

        .admin-dashboard {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #16213e; /* Darker blue for the container */
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        h1 {
            color: #d5006d; /* Pink color */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #d5006d; /* Pink color */
            color: white;
        }

        tr:hover {
            background-color:rgba(22, 33, 62, 0.74);
        }

        .repayment-button {
            background-color: #007bff; /* Blue color */
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            display: inline-block;
        }

        .repayment-button:hover {
            background-color: #0056b3; /* Darker blue */
        }
    </style>
</head>
<body>
    <div class="admin-dashboard">
        <h1>Repayment History Details</h1>

        <table>
            <thead>
                <tr>
                    <th>Borrower Name</th>
                    <th>Payment Amount</th>
                    <th>Payment Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while($detail = $repayment_details_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($detail['borrower_name']); ?></td>
                    <td>₹<?php echo number_format($detail['payment_amount'], 2); ?></td>
                    <td><?php echo date('Y-m-d H:i:s', strtotime($detail['transaction_date'])); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="loan_repayment_history.php" class="repayment-button">Back to Dashboard</a>
        
    </div>
</body>
</html>