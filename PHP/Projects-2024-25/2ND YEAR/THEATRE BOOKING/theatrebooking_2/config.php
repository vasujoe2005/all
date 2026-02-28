<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'theatre_booking';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

//session_start();
?>