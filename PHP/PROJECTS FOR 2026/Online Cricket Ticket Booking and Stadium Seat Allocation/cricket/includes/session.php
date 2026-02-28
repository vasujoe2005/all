<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: ../auth/login.php");
        exit();
    }
}

function requireAdmin() {
    requireLogin();
    if ($_SESSION['role'] !== 'admin') {
        header("Location: ../index.php");
        exit();
    }
}

function flash($name, $message = '', $type = 'success') {
    if (!empty($message)) {
        $_SESSION[$name] = ['message' => $message, 'type' => $type];
    } else {
        if (isset($_SESSION[$name])) {
            $msg = $_SESSION[$name];
            unset($_SESSION[$name]);
            return '<div class="alert alert-' . $msg['type'] . '">' . $msg['message'] . '</div>';
        }
    }
}
?>
