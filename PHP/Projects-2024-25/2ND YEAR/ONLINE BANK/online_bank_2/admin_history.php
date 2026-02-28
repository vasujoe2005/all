<?php
session_start();
require_once 'config.php';

// Ensure only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['account_number'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch loan history (active and completed)
$loan_history_query = "SELECT 
    l.loan_id, 
    u.name AS borrower_name, 
    u.account_number AS account_number, 
    lt.name AS loan_type, 
    l.amount, 
    l.status, 
    l.start_date,
    l.total_paid
FROM loans l
JOIN users u ON l.user_id = u.user_id
JOIN loan_types lt ON l.loan_type_id = lt.loan_type_id
WHERE l.status IN ('ACTIVE', 'PAID')
ORDER BY l.start_date DESC";
$loan_history_result = $conn->query($loan_history_query);

// Fetch transaction history (deposits and withdrawals)
$transaction_history_query = "SELECT 
    t.transaction_id, 
    u.name AS user_name, 
    u.account_number AS account_number,
    t.type, 
    t.amount, 
    t.transaction_date
FROM transactions t
JOIN users u ON t.user_id = u.user_id
WHERE t.type IN ('DEPOSIT', 'WITHDRAWAL')
ORDER BY t.transaction_date DESC
LIMIT 100";
$transaction_history_result = $conn->query($transaction_history_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Loan and Transaction History</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1a1a2e; /* Dark blue background */
            color: #eaeaea; /* Light text color */
        }

        .admin-dashboard {
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background-color: #16213e; /* Darker blue for the container */
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        h1 {
            color: #d5006d; /* Pink color */
        }

        .history-section {
            margin-top: 20px;
            background-color: #0f3460; /* Darker blue for history sections */
            padding: 20px;
            border-radius: 8px;
        }

        .filter-section {
            margin-bottom: 20px;
        }

        .filter-section input, 
        .filter-section select {
            margin-right: 10px;
            padding: 5px;
            background-color: #0f3460; /* Darker blue for input fields */
            color: #eaeaea; /* Light text color for input fields */
            border: 1px solid #ddd;
            border-radius: 5px;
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
            background-color: #0056b3;
        }

        .back-button {
            background-color: #007bff; /* Blue color */
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
            display: inline-block;
        }

        .back-button:hover {
            background-color: #0056b3; /* Darker blue */
        }
    </style>
</head>
<body>
    <div class="admin-dashboard">
        <h1>Loan Management System - History</h1>
        

        <div class="history-section">
            <h2>Loan History</h2>
            <div class="filter-section">
                <input type="text" id="loanSearchInput" placeholder="Search by Borrower Name">
                <select id="loanStatusFilter">
                    <option value="">All Statuses</option>
                    <option value="ACTIVE">Active Loans</option>
                    <option value="PAID">Completed Loans</option>
                </select>
            </div>
            <table id="loanHistoryTable">
                <thead>
                    <tr>
                        <th>Account Number</th>
                        <th>Borrower</th>
                        <th>Loan Type</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Start Date</th>
                        <th>Total Paid</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($loan = $loan_history_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($loan['account_number']); ?></td>
                        <td><?php echo htmlspecialchars($loan['borrower_name']); ?></td>
                        <td><?php echo htmlspecialchars($loan['loan_type']); ?></td>
                        <td>₹<?php echo number_format($loan['amount'], 2); ?></td>
                        <td><?php echo htmlspecialchars($loan['status']); ?></td>
                        <td><?php echo date('Y-m-d', strtotime($loan['start_date'])); ?></td>
                        <td>₹<?php echo number_format($loan['total_paid'], 2); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="history-section">
            <h2>Transaction History</h2>
            <div class="filter-section">
                <input type="text" id="transactionSearchInput" placeholder="Search by User Name">
                <select id="transactionTypeFilter">
                    <option value="">All Types</option>
                    <option value="DEPOSIT">Deposits</option>
                    <option value="WITHDRAWAL">Withdrawals</option>
                </select>
            </div>
            <table id="transactionHistoryTable">
                <thead>
                    <tr>
                        <th>Account Number</th>
                        <th>User</th>
                        <th>Transaction Type</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($transaction = $transaction_history_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($transaction['account_number']); ?></td>
                        <td><?php echo htmlspecialchars($transaction['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($transaction['type']); ?></td>
                        <td>₹<?php echo number_format($transaction['amount'], 2); ?></td>
                        <td><?php echo date('Y-m-d H:i:s', strtotime($transaction['transaction_date'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

        </div>
        <a href="admin_dashboard.php" class="back-button">Back to Dashboard</a>

    </div>

    <script>
        // Simple client-side filtering for tables
        document.getElementById('loanSearchInput').addEventListener('keyup', function() {
            filterTable('loanHistoryTable', 1, this.value);
        });

        document.getElementById('loanStatusFilter').addEventListener('change', function() {
            filterTable('loanHistoryTable', 4, this.value);
        });

        document.getElementById('transactionSearchInput').addEventListener('keyup', function() {
            filterTable('transactionHistoryTable', 1, this.value);
        });

        document.getElementById('transactionTypeFilter').addEventListener('change', function() {
            filterTable('transactionHistoryTable', 2, this.value);
        });

        function filterTable(tableId, columnIndex, filterValue) {
            var table = document.getElementById(tableId);
            var rows = table.getElementsByTagName('tr');
            
            for (var i = 1; i < rows.length; i++) {
                var cell = rows[i].getElementsByTagName('td')[columnIndex];
                var show = !filterValue || 
                    cell.textContent.toLowerCase().indexOf(filterValue.toLowerCase()) > -1;
                rows[i].style.display = show ? '' : 'none';
            }
        }
    </script>
</body>
</html>