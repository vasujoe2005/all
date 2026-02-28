<?php
session_start();
require_once 'config.php';

// Ensure only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['account_number'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch dashboard statistics
$total_loans_query = "SELECT 
    COUNT(*) as total_loans,
    SUM(CASE WHEN status = 'ACTIVE' THEN 1 ELSE 0 END) as active_loans,
    SUM(CASE WHEN status = 'PENDING' THEN 1 ELSE 0 END) as pending_loans,
    SUM(amount) as total_loan_amount
FROM loans";
$total_loans_result = $conn->query($total_loans_query);
$total_loans = $total_loans_result->fetch_assoc();

$total_deposits_query = "SELECT 
    SUM(CASE WHEN type = 'DEPOSIT' THEN amount ELSE 0 END) as total_deposits,
    SUM(CASE WHEN type = 'WITHDRAWAL' THEN amount ELSE 0 END) as total_withdrawals
FROM transactions";
$total_deposits_result = $conn->query($total_deposits_query);
$total_deposits = $total_deposits_result->fetch_assoc();

// Fetch pending loan applications
$pending_loans_query = "SELECT l.*, u.name, lt.name as loan_type 
                        FROM loans l
                        JOIN users u ON l.user_id = u.user_id
                        JOIN loan_types lt ON l.loan_type_id = lt.loan_type_id
                        WHERE l.status = 'PENDING'";
$pending_loans_result = $conn->query($pending_loans_query);

// Handle loan approval/rejection
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $loan_id = $_POST['loan_id'];
    $action = $_POST['action'];

    $update_query = "UPDATE loans SET status = ? WHERE loan_id = ?";
    $stmt = executeQuery($conn, $update_query, 'si', [
        $action == 'approve' ? 'ACTIVE' : 'REJECTED', 
        $loan_id
    ]);

    header("Location: admin_dashboard.php");
    exit();
}

// Logout functionality
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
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
        .dashboard-stats {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .stat-card {
            background-color: #d5006d; /* Rose color */
            color: white;
            padding: 15px;
            border-radius: 5px;
            flex: 1;
            margin: 5px;
            text-align: center;
        }
        .financial-summary {
            margin-top: 20px;
        }
        .summary-stats {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            color: #333; /* Dark text for summary stats */
        }
        .pending-loans {
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background-color: #0f3460; /* Darker blue for table */
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            color: #eaeaea; /* Light text color for table */
        }
        .stat-card h3 {
    margin-bottom: 10px;
    color: #eaeaea; /* Pink color for headings */
}
        th {
            background-color: #007bff; /* Blue color */
            color: white;
        }
        tr:hover {
            background-color:  #0056b3; /* Light hover effect */
        }
        .admin-actions {
            margin-top: 20px;
        }
        .admin-actions a {
            background-color: #007bff; /* Blue color */
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-right: 10px;
        }
        .admin-actions a:hover {
            background-color: #0056b3; /* Darker blue */
        }
        .repayment-button {
            background-color: #28a745; /* Green color */
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            display: inline-block;
        }
        .repayment-button:hover {
            background-color: #218838; /* Darker green */
        }
    </style>
</head>
<body>
    <div class="admin-dashboard">
        <h1>Admin Dashboard</h1>

        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Total Loans</h3>
                <p><?php echo $total_loans['total_loans']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Active Loans</h3>
                <p><?php echo $total_loans['active_loans']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Pending Loans</h3>
                <p><?php echo $total_loans['pending_loans']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Loan Amount</h3>
                <p>₹<?php echo number_format($total_loans['total_loan_amount'], 2); ?></p>
            </div>
        </div>

        <div class="financial-summary">
            <h2>Financial Summary</h2>
            <div class="summary-stats">
                <div>Total Deposits: ₹<?php echo number_format($total_deposits['total_deposits'], 2); ?></div>
                <div>Total Withdrawals: ₹<?php echo number_format($total_deposits['total_withdrawals'], 2); ?></div>
            </div>
        </div>

        <div class="pending-loans">
            <h2>Pending Loan Applications</h2>
            <table>
                <thead>
                    <tr>
                        <th>Borrower</th>
                        <th>Loan Type</th>
                        <th>Amount</th>
                        <th>Tenure</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($loan = $pending_loans_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $loan['name']; ?></td>
                        <td><?php echo $loan['loan_type']; ?></td>
                        <td>₹<?php echo number_format($loan['amount'], 2); ?></td>
                        <td><?php echo $loan['tenure']; ?> Months</td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="loan_id" value="<?php echo $loan['loan_id']; ?>">
                                <button type="submit" name="action" value="approve" style="background-color: #28a745; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer;">Approve</button>
                                <button type="submit" name="action" value="reject" style="background-color: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer;">Reject</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="admin-actions">
            <a href="admin_history.php">View History</a>
            <a href="userhistory.php">User  Details</a>
            <a href="loan_repayment_history.php" class="repayment-button">View Loan Repayment History</a>
            <a href="?action=logout" class="logout-button">Logout</a>
        </div>
    </div>
</body>
</html>