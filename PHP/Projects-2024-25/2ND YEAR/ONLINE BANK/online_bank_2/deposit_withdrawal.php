<?php
session_start();
require_once 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user balance
$balance_query = "SELECT balance FROM users WHERE user_id = ?";
$stmt = executeQuery($conn, $balance_query, 'i', [$user_id]);
$balance = $stmt->get_result()->fetch_assoc()['balance'];

// Handle deposit
if (isset($_POST['deposit'])) {
    $deposit_amount = $_POST['deposit_amount'];
    
    // Update user balance
    $update_query = "UPDATE users SET balance = balance + ? WHERE user_id = ?";
    $stmt = executeQuery($conn, $update_query, 'di', [$deposit_amount, $user_id]);

    // Record transaction
    $transaction_query = "INSERT INTO transactions (user_id, type, amount) VALUES (?, 'DEPOSIT', ?)";
    $stmt = executeQuery($conn, $transaction_query, 'id', [$user_id, $deposit_amount]);

    header("Location: deposit_withdrawal.php");
    exit();
}

// Handle withdrawal
if (isset($_POST['withdraw'])) {
    $withdraw_amount = $_POST['withdraw_amount'];
    
    if ($withdraw_amount <= $balance) {
        // Update user balance
        $update_query = "UPDATE users SET balance = balance - ? WHERE user_id = ?";
        $stmt = executeQuery($conn, $update_query, 'di', [$withdraw_amount, $user_id]);

        // Record transaction
        $transaction_query = "INSERT INTO transactions (user_id, type, amount) VALUES (?, 'WITHDRAWAL', ?)";
        $stmt = executeQuery($conn, $transaction_query, 'id', [$user_id, $withdraw_amount]);

        header("Location: deposit_withdrawal.php");
        exit();
    } else {
        $error = "Insufficient balance";
    }
}

// Fetch transaction history
$transaction_query = "SELECT * FROM transactions WHERE user_id = ? ORDER BY transaction_date DESC LIMIT 10";
$stmt = executeQuery($conn, $transaction_query, 'i', [$user_id]);
$transactions = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Deposit & Withdrawal</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1a1a2e; /* Dark blue background */
            color: #eaeaea; /* Light text color */
        }
        .deposit-withdrawal-container {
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
        .section {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 5px;
            background-color: #16213e;
        }
        .section h3 {
            color: #007bff; /* Blue color */
        }
        input[type="number"] {
            width: calc(100% - 22px);
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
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
            color: red;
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
            margin-bottom: 20px;
        }
        .back-button:hover {
            background-color: #0056b3; /* Darker blue */
        }
    </style>
</head>
<body>
    <div class="deposit-withdrawal-container">
        <h2>Account Balance: ₹<?php echo number_format($balance, 2); ?></h2>

        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

        <a href="account_details.php" class="back-button">Back to Dashboard</a>

        <div class="section deposit-section">
            <h3>Deposit Money</h3>
            <form method="post">
                <input type="number" name="deposit_amount" required>
                <button type="submit" name="deposit">Deposit Money</button>
            </form>
        </div>

        <div class="section withdrawal-section">
            <h3>Withdraw Money</h3>
            <form method="post">
                <input type="number" name="withdraw_amount" required>
                <button type="submit" name="withdraw">Withdraw Money</button>
            </form>
        </div>

        <div class="section transaction-history">
            <h3>Recent Transactions</h3>
            <table>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Amount</th>
                </tr>
                <?php while($transaction = $transactions->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $transaction['transaction_date']; ?></td>
                    <td><?php echo $transaction['type']; ?></td>
                    <td>₹<?php echo number_format($transaction['amount'], 2); ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>