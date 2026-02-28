<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $action = $_POST['action'];
    
    if ($action == 'approve') {
        // Calculate dates
        $cat_res = $conn->query("SELECT p.*, c.validity_days FROM passes p JOIN pass_categories c ON p.category_id = c.id WHERE p.id=$id");
        $pass_data = $cat_res->fetch_assoc();
        
        $issue_date = date('Y-m-d');
        $expiry_date = date('Y-m-d', strtotime("+" . $pass_data['validity_days'] . " days"));
        $new_pass_id = 'MP-' . date('Y') . '-' . str_pad($id, 6, '0', STR_PAD_LEFT);
        
        $stmt = $conn->prepare("UPDATE passes SET status='approved', pass_id=?, issue_date=?, expiry_date=? WHERE id=?");
        $stmt->bind_param("sssi", $new_pass_id, $issue_date, $expiry_date, $id);
        $stmt->execute();
        
    } elseif ($action == 'reject') {
        $conn->query("UPDATE passes SET status='rejected' WHERE id=$id");
    }
    
    header("Location: applications.php");
    exit();
}

$status_filter = isset($_GET['status']) ? $_GET['status'] : 'pending';
$sql = "SELECT p.*, u.fullname, c.name as cat_name 
        FROM passes p 
        JOIN users u ON p.user_id = u.id 
        JOIN pass_categories c ON p.category_id = c.id 
        WHERE p.status = ?
        ORDER BY p.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $status_filter);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Applications - Online Public Transport Pass System</title>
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
                <a href="applications.php" class="nav-item active">
                    <i data-lucide="file-text" size="20"></i> Applications
                </a>
                <a href="categories.php" class="nav-item">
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
                    <h1 class="page-title">Manage Applications</h1>
                </div>

                <div class="card">
                     <div style="margin-bottom: 1.5rem; display: flex; gap: 1rem; border-bottom: 1px solid var(--border); padding-bottom: 1rem;">
                        <a href="?status=pending" class="btn <?php echo $status_filter=='pending'?'btn-primary':'btn-secondary'; ?>">Pending</a>
                        <a href="?status=approved" class="btn <?php echo $status_filter=='approved'?'btn-primary':'btn-secondary'; ?>">Approved</a>
                        <a href="?status=rejected" class="btn <?php echo $status_filter=='rejected'?'btn-primary':'btn-secondary'; ?>">Rejected</a>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Applicant</th>
                                    <th>Pass Details</th>
                                    <th>Route</th>
                                    <th>Applied On</th>
                                    <th>Document</th>
                                    <th>Status / Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 500;"><?php echo htmlspecialchars($row['fullname']); ?></div>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['cat_name']); ?></td>
                                    <td>
                                        <div style="font-size: 0.85rem;"><?php echo htmlspecialchars($row['source']); ?></div>
                                        <div style="font-size: 0.85rem; color: var(--text-muted);">to <?php echo htmlspecialchars($row['destination']); ?></div>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <a href="../<?php echo $row['document_path']; ?>" target="_blank" class="btn btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                                            <i data-lucide="eye" size="14"></i> View
                                        </a>
                                    </td>
                                    <td>
                                        <?php if($row['status'] == 'pending'): ?>
                                            <form method="POST" style="display: flex; gap: 0.5rem;">
                                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" name="action" value="approve" class="btn" style="background: #dcfce7; color: #166534; padding: 0.4rem 0.8rem; border:none; font-size: 0.85rem;">Approve</button>
                                                <button type="submit" name="action" value="reject" class="btn" style="background: #fee2e2; color: #991b1b; padding: 0.4rem 0.8rem; border:none; font-size: 0.85rem;">Reject</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="badge badge-<?php echo $row['status'] == 'approved' ? 'success' : 'error'; ?>">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        <?php if($result->num_rows == 0): ?>
                            <div style="padding: 2rem; text-align: center; color: var(--text-muted);">No applications found.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>
