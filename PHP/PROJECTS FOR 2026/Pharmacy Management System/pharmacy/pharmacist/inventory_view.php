<?php
require_once '../includes/config.php';
require_once '../includes/auth_session.php';
// Pharmacist View Only
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Inventory - Pharmacy System</title>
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
                    <h1>Stock Availability</h1>
                    <p class="text-muted">Check medicine details and locations</p>
                </div>
            </header>

            <div class="table-container">
                <div style="padding: 1rem; border-bottom: 1px solid #f3f4f6;">
                    <input type="text" id="filterInput" class="form-control" placeholder="Type to filter list..." style="max-width: 300px;">
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Manufacturer</th>
                            <th>Salt</th>
                            <th>Price</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody id="inventoryBody">
                        <?php
                        // Pharmacist read-only view
                        $sql = "SELECT m.*, c.name as category_name 
                                FROM medicines m 
                                LEFT JOIN categories c ON m.category_id = c.id 
                                ORDER BY m.name ASC";
                        $stmt = $pdo->query($sql);
                        
                        while ($row = $stmt->fetch()) {
                             $is_low = $row['quantity'] < 10;
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['category_name'] ?? '-') . "</td>";
                            echo "<td>" . htmlspecialchars($row['manufacturer']) . "</td>";
                            echo "<td><small>" . htmlspecialchars($row['salt_name']) . "</small></td>";
                            echo "<td>" . format_currency($row['price']) . "</td>";
                            echo "<td>";
                            if ($is_low) echo "<span class='badge badge-warning'>" . $row['quantity'] . "</span>";
                            else echo $row['quantity'];
                            echo "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>

    <script>
        document.getElementById('filterInput').addEventListener('keyup', function() {
            let filter = this.value.toUpperCase();
            let rows = document.getElementById('inventoryBody').getElementsByTagName('tr');
            
            for (let i = 0; i < rows.length; i++) {
                let txtValue = rows[i].textContent || rows[i].innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    rows[i].style.display = "";
                } else {
                    rows[i].style.display = "none";
                }
            }
        });
    </script>
</body>
</html>
