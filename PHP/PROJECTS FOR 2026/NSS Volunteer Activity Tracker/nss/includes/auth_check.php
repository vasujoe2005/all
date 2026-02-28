<?php
function checkAuth($required_role = null) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /2025/nss/auth/login.php");
        exit();
    }
    
    if ($required_role && $_SESSION['role'] !== $required_role) {
        // Redirect to their respective dashboard if they try to access wrong area
        if ($_SESSION['role'] === 'admin') {
            header("Location: /2025/nss/admin/dashboard.php");
        } else {
            header("Location: /2025/nss/volunteer/dashboard.php");
        }
        exit();
    }
}
?>
