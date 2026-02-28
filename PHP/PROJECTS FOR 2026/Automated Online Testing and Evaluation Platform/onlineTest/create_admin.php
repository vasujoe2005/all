<?php
require_once 'config/db.php';

// Check if admin already exists
$stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'admin'");
$stmt->execute();
if ($stmt->rowCount() > 0) {
    echo "Admin user already exists.";
} else {
    $password = password_hash('password123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
    if ($stmt->execute(['Super Admin', 'admin@cbt.com', $password])) {
        echo "Admin user created successfully.<br>";
        echo "Email: admin@cbt.com<br>";
        echo "Password: password123";
    } else {
        echo "Error creating admin user.";
    }
}
?>
