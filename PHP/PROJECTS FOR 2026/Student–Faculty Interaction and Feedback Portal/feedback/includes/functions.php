<?php
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireRole($role) {
    if (!isLoggedIn() || $_SESSION['role'] !== $role) {
        header("Location: ../index.php");
        exit();
    }
}

function sanitize($conn, $input) {
    return htmlspecialchars(mysqli_real_escape_string($conn, $input));
}
?>
