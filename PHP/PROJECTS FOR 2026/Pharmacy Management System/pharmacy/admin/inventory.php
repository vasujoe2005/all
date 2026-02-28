<?php
require_once '../includes/config.php';
require_once '../includes/auth_session.php';
check_role('admin');

// Handle Deletion
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM medicines WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header("Location: inventory.php?msg=deleted");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory - Pharmacy System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    
    <div class="dashboard-wrapper">
        <?php include '../includes/sidebar.php'; ?>
        
        <main class="main-content fade-in">
            <header class="header">
                <div>
                    <h1>Inventory Management</h1>
                    <p class="text-muted">Manage all medicines and stock levels</p>
                </div>
                <div>
                    <a href="add_medicine.php" class="btn btn-primary">
                        <i class="ri-add-line"></i> Add New Medicine
                    </a>
                </div>
            </header>

            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
                <div style="background: #ecfdf5; color: #10b981; padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem;">
                    Medicine deleted successfully.
                </div>
            <?php endif; ?>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Expiry</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Join with categories to get category name
                        $sql = "SELECT m.*, c.name as category_name 
                                FROM medicines m 
                                LEFT JOIN categories c ON m.category_id = c.id 
                                ORDER BY m.created_at DESC";
                        $stmt = $pdo->query($sql);
                        
                        if ($stmt->rowCount() > 0) {
                            while ($row = $stmt->fetch()) {
                                $is_low = $row['quantity'] < 10;
                                $is_expired = strtotime($row['expiry_date']) <= time();
                                
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['name']) . 
                                     "<br><small class='text-muted'>" . htmlspecialchars($row['manufacturer'] ?? '') . "</small></td>";
                                echo "<td>" . htmlspecialchars($row['category_name'] ?? 'N/A') . "</td>";
                                echo "<td>" . format_currency($row['price']) . "</td>";
                                
                                echo "<td>";
                                if ($is_low) echo "<span class='badge badge-warning'>" . $row['quantity'] . "</span>";
                                else echo $row['quantity'];
                                echo "</td>";
                                
                                echo "<td>";
                                if ($is_expired) echo "<span class='badge badge-danger'>" . $row['expiry_date'] . "</span>";
                                else echo $row['expiry_date'];
                                echo "</td>";
                                
                                echo "<td>
                                        <a href='edit_medicine.php?id=" . $row['id'] . "' class='btn btn-primary' style='padding: 0.25rem 0.5rem; font-size: 0.8rem;'><i class='ri-pencil-line'></i></a>
                                        <a href='inventory.php?delete_id=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\")' class='btn btn-danger' style='padding: 0.25rem 0.5rem; font-size: 0.8rem;'><i class='ri-delete-bin-line'></i></a>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center;'>No medicines found. Add one to get started!</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>

</body>
</html>
