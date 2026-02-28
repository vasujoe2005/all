<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}
include 'config/db.php';

$user_id = $_SESSION['user_id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    
    $stmt = $conn->prepare("UPDATE users SET fullname=?, phone=? WHERE id=?");
    $stmt->bind_param("ssi", $fullname, $phone, $user_id);
    if($stmt->execute()) {
        $_SESSION['name'] = $fullname;
        $message = "Profile updated successfully!";
    } else {
        $message = "Error updating profile.";
    }
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - Online Public Transport Pass System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                Online Public Transport Pass System
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item">
                    <i data-lucide="ticket" size="20"></i> My Passes
                </a>
                <a href="apply_pass.php" class="nav-item">
                    <i data-lucide="plus-circle" size="20"></i> Apply New
                </a>
                <a href="profile.php" class="nav-item active">
                    <i data-lucide="user" size="20"></i> Profile
                </a>
            </nav>
        </div>

        <div class="main-wrapper">
             <div class="top-navbar">
                <div style="font-weight: 600;">My Profile</div>
                <a href="logout.php" class="btn btn-secondary" style="font-size:0.85rem;">Logout</a>
            </div>

            <div class="content-area" style="display: flex; justify-content: center; align-items: flex-start; min-height: 80vh;">
                
                <div class="card" style="width: 100%; max-width: 600px; margin-top: 2rem;">
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <div style="width: 90px; height: 90px; background: var(--primary); border-radius: 50%; color: white; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: bold; margin: 0 auto 1rem auto; box-shadow: 0 4px 6px rgba(16, 185, 129, 0.3);">
                            <?php echo strtoupper(substr($user['fullname'], 0, 1)); ?>
                        </div>
                        <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--text-main);"><?php echo htmlspecialchars($user['fullname']); ?></h2>
                        <div style="color: var(--secondary);"><?php echo htmlspecialchars($user['email']); ?></div>
                    </div>

                    <?php if($message): ?>
                        <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: var(--radius); margin-bottom: 1.5rem; text-align: center; border: 1px solid #10b981;">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                        </div>
                        
                         <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                        </div>
                        
                        <div style="margin-top: 2rem;">
                            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.8rem;">Update Profile</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>
