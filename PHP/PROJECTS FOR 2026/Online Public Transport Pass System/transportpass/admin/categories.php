<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
include '../config/db.php';

// EDIT MODE logic
$is_edit = false;
$edit_data = [
    'name' => '',
    'description' => '',
    'price' => '',
    'validity_days' => '',
    'id' => ''
];

if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM pass_categories WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $is_edit = true;
        $edit_data = $row;
    }
}

// Handle Form Submit (Add or Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $days = $_POST['days'];
    $desc = $_POST['description'];
    
    if (isset($_POST['update_id']) && !empty($_POST['update_id'])) {
        // Update
        $id = $_POST['update_id'];
        $stmt = $conn->prepare("UPDATE pass_categories SET name=?, description=?, price=?, validity_days=? WHERE id=?");
        $stmt->bind_param("ssdii", $name, $desc, $price, $days, $id);
        $stmt->execute();
        $msg = "Category updated successfully.";
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO pass_categories (name, description, price, validity_days) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssdi", $name, $desc, $price, $days);
        $stmt->execute();
        $msg = "Category added successfully.";
    }
    
    // Refresh to clear form
    header("Location: categories.php");
    exit();
}

// Delete Category
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM pass_categories WHERE id=$id");
    header("Location: categories.php");
    exit();
}

$result = $conn->query("SELECT * FROM pass_categories ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Categories - Online Public Transport Pass System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                Online Public Transport Pass System Admin
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item">
                    <i data-lucide="layout-dashboard" size="20"></i> Dashboard
                </a>
                <a href="applications.php" class="nav-item">
                    <i data-lucide="file-text" size="20"></i> Applications
                </a>
                <a href="categories.php" class="nav-item active">
                    <i data-lucide="tags" size="20"></i> Categories
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-wrapper">
            <div class="top-navbar">
                <a href="../logout.php" class="btn btn-secondary" style="font-size:0.85rem;">Logout</a>
            </div>
            
            <div class="content-area">
                <div class="page-header">
                    <h1 class="page-title">Manage Categories</h1>
                </div>

                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
                    <!-- List Categories -->
                    <div class="card">
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Category Name</th>
                                        <th>Cost</th>
                                        <th>Validity</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div style="font-weight: 500; color: var(--text-main);"><?php echo htmlspecialchars($row['name']); ?></div>
                                            <div style="font-size: 0.85rem; color: var(--text-muted);"><?php echo htmlspecialchars($row['description']); ?></div>
                                        </td>
                                        <td style="font-weight: 600;">₹<?php echo number_format($row['price'], 2); ?></td>
                                        <td><?php echo $row['validity_days']; ?> Days</td>
                                        <td>
                                            <div style="display: flex; gap: 0.5rem;">
                                                <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-secondary" style="padding: 0.4rem 0.8rem;">
                                                    <i data-lucide="edit-2" size="14"></i>
                                                </a>
                                                <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger" style="padding: 0.4rem 0.8rem; background: #fee2e2; border:none;" onclick="return confirm('Delete this category?');">
                                                    <i data-lucide="trash" size="14"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Add/Edit Form -->
                    <div class="card" style="height: fit-content;">
                        <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; font-weight: 600;">
                            <?php echo $is_edit ? 'Edit Category' : 'Add New Category'; ?>
                        </h3>
                        
                        <form method="POST">
                            <input type="hidden" name="update_id" value="<?php echo $edit_data['id']; ?>">
                            
                            <div class="form-group">
                                <label class="form-label">Category Name</label>
                                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($edit_data['name']); ?>" required placeholder="e.g. Student Pass">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3" required placeholder="Short description"><?php echo htmlspecialchars($edit_data['description']); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Price (₹)</label>
                                <input type="number" step="0.01" name="price" class="form-control" value="<?php echo htmlspecialchars($edit_data['price']); ?>" required placeholder="0.00">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Validity (Days)</label>
                                <input type="number" name="days" class="form-control" value="<?php echo htmlspecialchars($edit_data['validity_days']); ?>" required placeholder="30">
                            </div>

                            <div style="display: flex; gap: 1rem;">
                                <button type="submit" class="btn btn-primary" style="flex: 1;">
                                    <?php echo $is_edit ? 'Update Category' : 'Add Category'; ?>
                                </button>
                                <?php if($is_edit): ?>
                                    <a href="categories.php" class="btn btn-secondary">Cancel</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>
