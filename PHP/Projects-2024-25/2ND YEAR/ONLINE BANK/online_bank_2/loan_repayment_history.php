<?php
session_start();
require_once 'config.php';

// Ensure only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['account_number'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch comprehensive loan repayment history without duplicates
$repayment_history_query = "SELECT 
    u.name AS borrower_name, 
    u.account_number AS account_number, 
    l.loan_type_id,
    lt.name AS loan_type,
    SUM(t.amount) AS total_payment_amount, 
    l.amount AS total_loan_amount,
    l.tenure,
    l.status AS loan_status,
    l.loan_id
FROM transactions t
JOIN users u ON t.user_id = u.user_id
JOIN loans l ON t.user_id = l.user_id
JOIN loan_types lt ON l.loan_type_id = lt.loan_type_id
WHERE t.type = 'LOAN_PAYMENT'
GROUP BY l.loan_id
ORDER BY MAX(t.transaction_date) DESC
LIMIT 200";
$repayment_history_result = $conn->query($repayment_history_query);

// Calculate total repayments
$total_repayments_query = "SELECT 
    COUNT(DISTINCT l.loan_id) AS total_repayments,
    SUM(t.amount) AS total_repayment_amount
FROM transactions t
JOIN loans l ON t.user_id = l.user_id
WHERE t.type = 'LOAN_PAYMENT'";
$total_repayments_result = $conn->query($total_repayments_query)->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Loan Repayment History</title>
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

        .repayment-summary {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .summary-card {
            background-color: #0f3460; /* Darker blue for summary cards */
            color: #eaeaea; /* Light text color */
            padding: 15px;
            border-radius: 5px;
            flex: 1;
            margin-right: 10px;
        }

        .summary-card:last-child {
            margin-right: 0; /* Remove margin for the last card */
        }

        .filter-section {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }

        input[type="text"], input[type="date"], select {
            width: calc(100% - 22px);
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #0f3460; /* Darker blue for input fields */
            color: #eaeaea; /* Light text color for input fields */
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
            background-color:rgba(26, 26, 46, 0.49);
        }

        .view-button {
            background-color: #d5006d; /* Pink color */
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }

        .view-button:hover {
            background-color: #ff6f61; /* Lighter pink */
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
        <h1>Loan Repayment History</h1>

        <div class="repayment-summary">
            <div class="summary-card">
                <h3>Total Repayments</h3>
                <p><?php echo number_format($total_repayments_result['total_repayments']); ?></p>
            </div>
            <div class="summary-card">
                <h3>Total Repayment Amount</h3>
                <p>$<?php echo number_format($total_repayments_result['total_repayment_amount'], 2); ?></p>
            </div>
        </div>

        <div class="filter-section">
            <input type="text" id="borrowerSearch" placeholder="Search Borrower Name">
            <select id="loanTypeFilter">
                <option value="">All Loan Types</option>
                <?php 
                // Fetch unique loan types
                $loan_types_query = "SELECT DISTINCT name FROM loan_types";
                $loan_types_result = $conn->query($loan_types_query);
                while($type = $loan_types_result->fetch_assoc()): 
                ?>
                    <option value="<?php echo htmlspecialchars($type['name']); ?>">
                        <?php echo htmlspecialchars($type['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <input type="date" id="dateFilter">
        </div>

        <table id="repaymentHistoryTable">
            <thead>
                <tr>
                    <th>Borrower Name</th>
                    <th>Account Number</th>
                    <th>Loan Type</th>
                    <th>Total Payment Amount</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <?php while($repayment = $repayment_history_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($repayment['borrower_name']); ?></td>
                    <td><?php echo htmlspecialchars($repayment['account_number']); ?></td>
                    <td><?php echo htmlspecialchars($repayment['loan_type']); ?></td>
                    <td>₹<?php echo number_format($repayment['total_payment_amount'], 2); ?></td>
                    <td>
                        <form action="view_repayment_history.php" method="GET">
                            <input type="hidden" name="loan_id" value="<?php echo htmlspecialchars($repayment['loan_id']); ?>">
                            <button type="submit" class="view-button">View</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="admin_dashboard.php" class="repayment-button">Back to Dashboard</a>

    </div>

    <script>
        // Client-side filtering
        document.getElementById('borrowerSearch').addEventListener('keyup', function() {
            filterTable('repaymentHistoryTable', 0, this.value);
        });

        document.getElementById('loanTypeFilter').addEventListener('change', function() {
            filterTable('repaymentHistoryTable', 2, this.value);
        });

        document.getElementById('dateFilter').addEventListener('change', function() {
            filterTableByDate('repaymentHistoryTable', 4, this.value);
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

        function filterTableByDate(tableId, columnIndex, filterValue) {
            var table = document.getElementById(tableId);
            var rows = table.getElementsByTagName('tr');
            
            for (var i = 1; i < rows.length; i++) {
                var cell = rows[i].getElementsByTagName('td')[columnIndex];
                var show = !filterValue || 
                    cell.textContent.startsWith(filterValue);
                rows[i].style.display = show ? '' : 'none';
            }
        }
    </script>

</body>
</html>