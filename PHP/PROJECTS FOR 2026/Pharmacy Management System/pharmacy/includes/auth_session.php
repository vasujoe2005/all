<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
// Optional: Check specific role if needed
function check_role($required_role) {
    if ($_SESSION['role'] !== $required_role) {
        // die("Access Denied");
        // Or redirect to their dashboard
        header("Location: ../" . $_SESSION['role'] . "/dashboard.php");
        exit();
    }
}
?>
