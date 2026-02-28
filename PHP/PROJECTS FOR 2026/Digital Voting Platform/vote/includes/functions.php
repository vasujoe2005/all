<?php
session_start();

// Set Timezone to System Time (Asia/Kolkata based on user location)
date_default_timezone_set('Asia/Kolkata'); 

if (file_exists(__DIR__ . '/settings_helper.php')) {
    require_once __DIR__ . '/settings_helper.php';
} elseif (file_exists('includes/settings_helper.php')) {
    require_once 'includes/settings_helper.php';
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function setFlash($message, $type = 'success') {
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function generateOTP() {
    return rand(100000, 999999);
}

// Simple encryption for demonstration (In production use libsodium)
function encryptVote($data, $key = 'secret_key') {
    return base64_encode($data); 
}
?>
