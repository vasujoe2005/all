<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php?role=admin");
    exit();
}
include 'db_connection.php';

// Handle user actions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['delete_user'])) {
        $user_id = $_POST['user_id'];
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $_SESSION['success'] = "User deleted successfully.";
    } elseif (isset($_POST['update_role'])) {
        $user_id = $_POST['user_id'];
        $new_role = $_POST['new_role'];
        $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ? AND role != 'admin'");
        $stmt->bind_param("si", $new_role, $user_id);
        $stmt->execute();
        $_SESSION['success'] = "User role updated successfully.";
    }
    header("Location: admin_manage_users.php");
    exit();
}

// Get all users except current admin
$stmt = $conn->prepare("SELECT id, username, email, role, name, phone, created_at FROM users WHERE id != ? ORDER BY created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$users = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }
        .nav h1 {
            color: #333;
            font-weight: 300;
        }
        .nav .welcome {
            color: #666;
            font-size: 14px;
        }
        .main-content {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .dashboard-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }
        .dashboard-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .back-link:hover {
            color: #764ba2;
        }
        .user-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .user-table th, .user-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        .user-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        .user-table tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
        }
        .role-badge {
            padding: 6px 12px;
            border-radius: 20px;
            color: white;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .role-badge.admin { background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%); }
        .role-badge.worker { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); }
        .role-badge.client { background: linear-gradient(135deg, #007bff 0%, #6610f2 100%); }
        .btn {
            background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            margin-right: 5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 53, 69, 0.5);
        }
        .btn.update {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
        }
        .btn.update:hover {
            box-shadow: 0 6px 20px rgba(255, 193, 7, 0.5);
        }
        .success {
            color: #28a745;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 500;
            background: rgba(40, 167, 69, 0.1);
            padding: 10px;
            border-radius: 10px;
            border-left: 4px solid #28a745;
        }
        .no-users {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 40px;
            background: rgba(255,255,255,0.5);
            border-radius: 10px;
        }
        @media (max-width: 768px) {
            .main-content {
                margin: 20px auto;
            }
            .dashboard-container {
                padding: 30px 20px;
            }
            .user-table {
                font-size: 14px;
            }
            .user-table th, .user-table td {
                padding: 10px;
            }
            .nav {
                flex-direction: column;
                text-align: center;
            }
            .nav .welcome {
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <nav class="nav">
        <h1>Manage Users</h1>
        <div class="welcome">Welcome, <?php echo $_SESSION['username']; ?>!</div>
    </nav>

    <div class="main-content">
        <div class="dashboard-container">
            <a href="admin_dashboard.php" class="back-link">&larr; Back to Dashboard</a>

        <?php
        if (isset($_SESSION['success'])) {
            echo '<div class="success">' . $_SESSION['success'] . '</div>';
            unset($_SESSION['success']);
        }
        ?>

        <?php if ($users->num_rows > 0): ?>
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone']); ?></td>
                            <td><span class="role-badge <?php echo $user['role']; ?>"><?php echo ucfirst($user['role']); ?></span></td>
                            <td><?php echo htmlspecialchars(date('M d, Y', strtotime($user['created_at']))); ?></td>
                            <td>
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <select name="new_role" style="padding: 4px; margin-right: 5px;">
                                        <option value="worker" <?php echo ($user['role'] == 'worker') ? 'selected' : ''; ?>>Worker</option>
                                        <option value="client" <?php echo ($user['role'] == 'client') ? 'selected' : ''; ?>>Client</option>
                                    </select>
                                    <button type="submit" name="update_role" class="btn update">Update Role</button>
                                    <button type="submit" name="delete_user" class="btn" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-users">No users found.</p>
        <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
