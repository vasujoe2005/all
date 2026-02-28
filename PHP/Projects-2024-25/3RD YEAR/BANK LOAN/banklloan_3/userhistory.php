<?php
session_start();
require_once 'config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['account_number'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Pagination settings
$records_per_page = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $records_per_page;

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';
$search_condition = '';
$search_params = [];
$search_types = '';

if (!empty($search)) {
    $search_condition = " WHERE name LIKE ? OR account_number LIKE ? OR email LIKE ? OR phone LIKE ? OR ifsc_code LIKE ? OR branch_name LIKE ?";
    $search_params = ["%$search%", "%$search%", "%$search%", "%$search%", "%$search%", "%$search%"];
    $search_types = 'ssssss';
}

// Get total number of records for pagination
$count_query = "SELECT COUNT(*) as total FROM users" . $search_condition;
$count_stmt = executeQuery($conn, $count_query, $search_types, $search_params);
$total_records = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_records / $records_per_page);

// Get users with pagination
$users_query = "SELECT * FROM users" . $search_condition . " ORDER BY user_id DESC LIMIT ?, ?";
$users_params = array_merge($search_params, [$offset, $records_per_page]);
$users_types = $search_types . 'ii';
$users_stmt = executeQuery($conn, $users_query, $users_types, $users_params);
$users = $users_stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Loan Management System - User History</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        header {
            background-color: #007bff;
            color: white;
            padding: 15px 0;
            margin-bottom: 20px;
        }
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        h1 {
            color: #d5006d;
            margin-bottom: 20px;
        }
        .page-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .search-box {
            margin-bottom: 20px;
            display: flex;
        }
        .search-box input {
            flex-grow: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px 0 0 5px;
        }
        .search-box button {
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f6f9fc;
        }
        .user-photo {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        .pagination a, .pagination span {
            display: inline-block;
            padding: 8px 16px;
            margin: 0 4px;
            background-color: white;
            border: 1px solid #ddd;
            color: #007bff;
            text-decoration: none;
            border-radius: 5px;
        }
        .pagination a:hover {
            background-color: #f0f4f8;
        }
        .pagination .active {
            background-color: #007bff;
            color: white;
            border: 1px solid #007bff;
        }
        .nav-links {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }
        .nav-links li {
            margin-right: 20px;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
        }
        .balance-positive {
            color: green;
        }
        .balance-negative {
            color: red;
        }
        .actions {
            display: flex;
            gap: 5px;
        }
        .actions a {
            padding: 6px 10px;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }
        
        .repayment-button {
            background-color: #0056b3; /* Green color */
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            display: inline-block;
        }
        .repayment-button:hover {
            background-color:  #0056b3; /* Darker green */
        }
    </style>
</head>
<body>
    

    <div class="container">
        <div class="page-title">
            <h1>User History</h1>
        </div>

        <form method="get" action="">
            <div class="search-box">
                <input type="text" name="search" placeholder="Search by name, account, email..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
            </div>
        </form>

        <?php if ($total_records > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Account Number</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>IFSC Code</th>
                        <th>Branch</th>
                        <th>Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $users->fetch_assoc()): ?>
                        <?php if ($user['user_id'] != 1): // Check if user_id is not 1 ?>
                            <tr>
                            
                                <td>
                                    <?php if (!empty($user['profile_photo']) && file_exists($user['profile_photo'])): ?>
                                        <img src="<?php echo $user['profile_photo']; ?>" alt="Profile Photo" class="user-photo">
                                    <?php else: ?>
                                        <img src="uploads/default.png" alt="Default Profile" class="user-photo">
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['account_number']); ?></td>
                                <td><?php echo htmlspecialchars($user['phone']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['ifsc_code']); ?></td>
                                <td><?php echo htmlspecialchars($user['branch_name'] ?? $user['branch']); ?></td>
                                <td class="<?php echo $user['balance'] < 0 ? 'balance-negative' : 'balance-positive'; ?>">
                                    ₹<?php echo number_format($user['balance'], 2); ?>
                                </td>
                                
                            </tr>
                        <?php endif; ?>
                    <?php endwhile; ?>
                </tbody>
            </table>

        <a href="admin_dashboard.php" class="repayment-button">Back to Dashboard</a>
            
        <?php else: ?>
            <div style="text-align: center; padding: 30px; background: white; border-radius: 5px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
                <p>No users found. <?php echo !empty($search) ? 'Try a different search term.' : ''; ?></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>