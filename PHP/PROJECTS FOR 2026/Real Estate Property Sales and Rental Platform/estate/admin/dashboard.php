<?php
include '../includes/db_connect.php';

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Stats
$users_count = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$props_count = $conn->query("SELECT COUNT(*) as c FROM properties")->fetch_assoc()['c'];
$active_props = $conn->query("SELECT COUNT(*) as c FROM properties WHERE status='available'")->fetch_assoc()['c'];

// Recent Users
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");

// Recent Properties
$props = $conn->query("SELECT * FROM properties ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Real Estate Property Sales and Rental Platform</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .stat-card {
            background: var(--card-bg);
            padding: 25px;
            border-radius: 16px;
            border: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }
        .table-container {
            overflow-x: auto;
            background: var(--card-bg);
            border-radius: 16px;
            border: 1px solid var(--glass-border);
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--glass-border);
            color: var(--text-muted);
        }
        th {
            color: var(--text-main);
            font-weight: 600;
        }
    </style>
</head>
<body>

<header>
    <div class="container">
        <nav>
            <a href="../index.php" class="logo" style="font-size: 1.2rem;">Real Estate Property Sales and Rental Platform Admin</a>
            <div class="nav-links">
                <a href="../index.php">View Site</a>
                <a href="../logout.php" class="btn btn-outline" style="padding: 8px 18px;">Logout</a>
            </div>
        </nav>
    </div>
</header>

<div class="container" style="padding: 40px 20px;">
    <h1 style="margin-bottom: 30px;">Dashboard Overview</h1>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--primary);">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <div style="font-size: 2rem; font-weight: 700;"><?php echo $users_count; ?></div>
                <div style="color: var(--text-muted);">Total Users</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--secondary);">
                <i class="fas fa-building"></i>
            </div>
            <div>
                <div style="font-size: 2rem; font-weight: 700;"><?php echo $props_count; ?></div>
                <div style="color: var(--text-muted);">Total Properties</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--success);">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <div style="font-size: 2rem; font-weight: 700;"><?php echo $active_props; ?></div>
                <div style="color: var(--text-muted);">Active Listings</div>
            </div>
        </div>
        
        <?php 
        $bookings_count = $conn->query("SELECT COUNT(*) as c FROM bookings")->fetch_assoc()['c'];
        ?>
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--accent);">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div>
                <div style="font-size: 2rem; font-weight: 700;"><?php echo $bookings_count; ?></div>
                <div style="color: var(--text-muted);">Bookings</div>
            </div>
        </div>
    </div>

    <!-- Pending Verification Section -->
    <?php 
    $pending_props = $conn->query("SELECT p.*, u.name as agent_name FROM properties p JOIN users u ON p.user_id = u.id WHERE p.status='pending' ORDER BY p.created_at ASC");
    if($pending_props->num_rows > 0):
    ?>
    <div style="margin-bottom: 40px;">
        <h2 style="margin-bottom: 20px; color: var(--accent);">Pending Approvals</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Property</th>
                        <th>Agent</th>
                        <th>Price</th>
                        <th>Location</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($pp = $pending_props->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <a href="../property_detail.php?id=<?php echo $pp['id']; ?>" target="_blank" style="color: var(--primary); text-decoration: none;">
                                <?php echo htmlspecialchars($pp['title']); ?> <i class="fas fa-external-link-alt" style="font-size: 0.8rem;"></i>
                            </a>
                        </td>
                        <td><?php echo htmlspecialchars($pp['agent_name']); ?></td>
                        <td>$<?php echo number_format($pp['price']); ?></td>
                        <td><?php echo htmlspecialchars($pp['location']); ?></td>
                        <td>
                            <a href="property_action.php?id=<?php echo $pp['id']; ?>&action=approve" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.8rem;">Approve</a>
                            <a href="property_action.php?id=<?php echo $pp['id']; ?>&action=reject" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.8rem; color: var(--danger); border-color: var(--danger);">Reject</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <div>
            <h3 style="margin-bottom: 20px;">Recent Users</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($u = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($u['name']); ?></td>
                            <td><span style="text-transform: capitalize;"><?php echo $u['role']; ?></span></td>
                            <td><?php echo date('M d, Y', strtotime($u['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div>
            <h3 style="margin-bottom: 20px;">Recent Properties</h3>
             <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Price</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                     <tbody>
                        <?php while($p = $props->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars(substr($p['title'], 0, 20)) . '...'; ?></td>
                            <td>₹<?php echo number_format($p['price']); ?></td>
                            <td>
                                <span style="
                                    background: <?php echo $p['status'] == 'available' ? 'rgba(16, 185, 129, 0.2)' : 'rgba(236, 72, 153, 0.2)'; ?>; 
                                    color: <?php echo $p['status'] == 'available' ? 'var(--success)' : 'var(--secondary)'; ?>;
                                    padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; text-transform: uppercase;">
                                    <?php echo $p['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

</body>
</html>
