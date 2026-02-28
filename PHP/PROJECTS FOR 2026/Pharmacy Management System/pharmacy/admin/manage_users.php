<?php
require_once '../includes/config.php';
require_once '../includes/auth_session.php';
check_role('admin');

$msg = '';

if (isset($_POST['add_user'])) {
    $username = clean_input($_POST['username']);
    $email = clean_input($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, :role)");
        $stmt->execute([':username'=>$username, ':email'=>$email, ':password'=>$hashed_password, ':role'=>$role]);
        $msg = "User created successfully.";
    } catch(PDOException $e) {
        $msg = "Error: " . $e->getMessage();
    }
}

// Delete
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    if ($id != $_SESSION['user_id']) { // Prevent self-delete
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        header("Location: manage_users.php?msg=deleted");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - Pharmacy System</title>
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
                    <h1>User Management</h1>
                    <p class="text-muted">Manage admins and pharmacists</p>
                </div>
            </header>

            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
                
                <div class="card">
                    <h3 style="margin-bottom: 1.5rem;">Add New User</h3>
                    <?php if($msg): ?>
                        <div style="padding: 0.75rem; background: #ecfdf5; color: #10b981; border-radius: 0.5rem; margin-bottom: 1rem;">
                            <?php echo $msg; ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-control">
                                <option value="pharmacist">Pharmacist</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <button type="submit" name="add_user" class="btn btn-primary btn-block">Create User</button>
                    </form>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $pdo->query("SELECT * FROM users");
                            while ($row = $stmt->fetch()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                echo "<td><span class='badge " . ($row['role']=='admin' ? 'badge-danger' : 'badge-success') . "'>" . strtoupper($row['role']) . "</span></td>";
                                echo "<td>";
                                if ($row['id'] != $_SESSION['user_id']) {
                                    echo "<a href='manage_users.php?delete_id=" . $row['id'] . "' class='btn btn-danger' style='padding: 0.25rem 0.5rem; font-size: 0.8rem;' onclick='return confirm(\"Are you sure?\")'><i class='ri-delete-bin-line'></i></a>";
                                }
                                echo "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </main>
    </div>

</body>
</html>
