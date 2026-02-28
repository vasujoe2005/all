<?php
session_start();
require_once 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch active loan
$loan_query = "SELECT l.*, lt.name as loan_type, lt.interest_rate 
               FROM loans l 
               JOIN loan_types lt ON l.loan_type_id = lt.loan_type_id 
               WHERE l.user_id = ? AND l.status = 'ACTIVE'";
$stmt = executeQuery($conn, $loan_query, 'i', [$user_id]);
$loan = $stmt->get_result()->fetch_assoc();

// Fetch user balance
$balance_query = "SELECT balance FROM users WHERE user_id = ?";
$stmt = executeQuery($conn, $balance_query, 'i', [$user_id]);
$balance = $stmt->get_result()->fetch_assoc()['balance'];

// Handle loan payment
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $payment_amount = $_POST['payment_amount'];
    
    if ($payment_amount <= $balance) {
        // Update total paid and remaining balance
        $update_loan_query = "UPDATE loans 
                               SET total_paid = total_paid + ?, 
                                   remaining_balance = amount - (total_paid + ?) ,
                                   status = CASE WHEN total_paid + ? >= amount THEN 'PAID' ELSE status END 
                               WHERE loan_id = ?";
        $stmt = executeQuery($conn, $update_loan_query, 'dddi', [$payment_amount, $payment_amount, $payment_amount, $loan['loan_id']]);

        // Deduct from user balance
        $update_balance_query = "UPDATE users SET balance = balance - ? WHERE user_id = ?";
        $stmt = executeQuery($conn, $update_balance_query, 'di', [$payment_amount, $user_id]);

        // Record transaction
        $transaction_query = "INSERT INTO transactions (user_id, type, amount) VALUES (?, 'LOAN_PAYMENT', ?)";
        $stmt = executeQuery($conn, $transaction_query, 'id', [$user_id, $payment_amount]);

        header("Location: loan_repayment.php");
        exit();
    } else {
        $error = "Insufficient balance for loan payment";
    }
}

// Fetch payment history
$payment_history_query = "SELECT * FROM transactions 
                           WHERE user_id = ? AND type = 'LOAN_PAYMENT' 
                           ORDER BY transaction_date DESC LIMIT 10";
$stmt = executeQuery($conn, $payment_history_query, 'i', [$user_id]);
$payment_history = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Loan Repayment</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1a1a2e; /* Dark blue background */
            color: #eaeaea; /* Light text color */
        }

        .loan-repayment-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #16213e; /* Darker blue for the container */
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        h2 {
            color: #d5006d; /* Pink color */
        }

        .loan-info {
            margin-bottom: 20px;
        }

        .payment-form {
            margin-bottom: 20px;
        }

        input[type="number"] {
            width: calc(100% - 22px);
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #0f3460; /* Darker blue for input fields */
            color: #eaeaea; /* Light text color for input fields */
        }

        input[type="number"]::placeholder {
            color: #eaeaea; /* Light placeholder text */
        }

        button {
            background-color: #d5006d; /* Pink color */
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background-color: #ff6f61; /* Lighter pink */
        }

        .error {
            color: #ff4d4d; /* Red color for error messages */
            margin-bottom: 10px;
        }

        .success {
            color: #4caf50; /* Green color for success messages */
            margin-bottom: 10px;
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
            background-color: #f1f1f1;
        }

        .back-button {
            background-color: #007bff; /* Blue color */
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-top: 20px;
            width: 19%;
            text-align: center;
        }

        .back-button:hover {
            background-color: #0056b3; /* Darker blue */
        }
    </style>
</head>
<body>
    <div class="loan-repayment-container">
        <?php if($loan): ?>
            <h2>Current Loan Details</h2>
            <div class="loan-info">
                <p>Loan Type: <?php echo $loan['loan_type']; ?></p>
                <p>Total Loan Amount: ₹<?php echo number_format($loan['amount'], 2); ?></p>
                <p>Interest Rate: <?php echo $loan['interest_rate']; ?>%</p>
                <p>Monthly Installment: ₹<?php echo number_format($loan['monthly_installment'], 2); ?></p>
                <p>Tenure: <?php echo $loan['tenure']; ?> Months</p>
                <p>Total Paid: ₹<?php echo number_format($loan['total_paid'], 2); ?></p>
                <p>Remaining Balance: ₹<?php echo number_format($loan['remaining_balance'], 2); ?></p>
            </div>

            <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

            <form method="post" class="payment-form">
                <label>Enter Payment Amount:</label>
                <input type="number" name="payment_amount" 
                       min="<?php echo $loan['monthly_installment']; ?>" 
                       max="<?php echo $loan['remaining_balance']; ?>" 
                       required>
                <button type="submit">Make Payment</button>
            </form>

            <div class="payment-history">
                <h3>Payment History</h3>
                <table>
                    <tr>
                        <th>Date</th>
                        <th>Amount</th>
                    </tr>
                    <?php while($payment = $payment_history->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $payment['transaction_date']; ?></td>
                        <td>₹<?php echo number_format($payment['amount'], 2); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        <?php else: ?>
            <p>No active loans found.</p>
 <?php endif; ?>
        <a href="account_details.php" class="back-button">Back to Dashboard</a>
    </div>
</body>
</html>