<?php
function generate_ticket_number() {
    return strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 7));
}

function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

function check_admin() {
    check_login();
    if ($_SESSION['role'] != 'admin') {
        header("Location: passenger_dashboard.php");
        exit();
    }
}

function check_passenger() {
    check_login();
    if ($_SESSION['role'] != 'passenger') {
        header("Location: admin_dashboard.php");
        exit();
    }
}
?>
