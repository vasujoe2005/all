<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php?role=admin");
    exit();
}
include 'db_connection.php';

// Handle category actions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add_category'])) {
        $category_name = trim($_POST['category_name']);
        if (!empty($category_name)) {
            $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->bind_param("s", $category_name);
            if ($stmt->execute()) {
                $_SESSION['success'] = "Category added successfully.";
            } else {
                $_SESSION['error'] = "Failed to add category.";
            }
        } else {
            $_SESSION['error'] = "Category name cannot be empty.";
        }
    } elseif (isset($_POST['delete_category'])) {
        $category_id = $_POST['category_id'];
        // Check if category is in use
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM worker_profiles WHERE category_id = ?");
        $stmt->bind_param("i", $category_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        
        if ($result['count'] == 0) {
            $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
            $stmt->bind_param("i", $category_id);
            if ($stmt->execute()) {
                $_SESSION['success'] = "Category deleted successfully.";
            } else {
                $_SESSION['error'] = "Failed to delete category.";
            }
        } else {
            $_SESSION['error'] = "Cannot delete category. It is currently assigned to workers.";
        }
    }
    header("Location: admin_manage_categories.php");
    exit();
}

// Get all categories
$categories = $conn->query("SELECT c.id, c.name, COUNT(wp.worker_id) as worker_count
                           FROM categories c
                           LEFT JOIN worker_profiles wp ON c.id = wp.category_id
                           GROUP BY c.id, c.name
                           ORDER BY c.name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories</title>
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
        .add-category-form {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .add-category-form h3 {
            margin-top: 0;
            color: #333;
            font-weight: 500;
        }
        .add-category-form form {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .add-category-form input[type="text"] {
            flex: 1;
            padding: 15px;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        .add-category-form input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
        }
        .add-category-form button {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border: none;
            padding: 15px 25px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }
        .add-category-form button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.5);
        }
        .category-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .category-table th, .category-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        .category-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        .category-table tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
        }
        .btn {
            background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 53, 69, 0.5);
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
        .error {
            color: #dc3545;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 500;
            background: rgba(220, 53, 69, 0.1);
            padding: 10px;
            border-radius: 10px;
            border-left: 4px solid #dc3545;
        }
        .no-categories {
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
            .add-category-form {
                padding: 20px;
            }
            .add-category-form form {
                flex-direction: column;
                align-items: stretch;
            }
            .category-table {
                font-size: 14px;
            }
            .category-table th, .category-table td {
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
    <div class="nav">
        <h1>Manage Categories</h1>
        <div class="welcome">Admin Panel</div>
    </div>
    <div class="main-content">
        <div class="dashboard-container">
            <a href="admin_dashboard.php" class="back-link">&larr; Back to Dashboard</a>
        
        <?php
        if (isset($_SESSION['success'])) {
            echo '<div class="success">' . $_SESSION['success'] . '</div>';
            unset($_SESSION['success']);
        }
        if (isset($_SESSION['error'])) {
            echo '<div class="error">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <div class="add-category-form">
            <h3>Add New Category</h3>
            <form method="post">
                <input type="text" name="category_name" placeholder="Enter category name" required>
                <button type="submit" name="add_category">Add Category</button>
            </form>
        </div>

        <h3>Existing Categories</h3>
        <?php if ($categories->num_rows > 0): ?>
            <table class="category-table">
                <thead>
                    <tr>
                        <th>Category Name</th>
                        <th>Workers Assigned</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($category = $categories->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($category['name']); ?></td>
                            <td><?php echo $category['worker_count']; ?></td>
                            <td>
                                <form method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this category?')">
                                    <input type="hidden" name="category_id" value="<?php echo $category['id']; ?>">
                                    <button type="submit" name="delete_category" class="btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-categories">No categories found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>
