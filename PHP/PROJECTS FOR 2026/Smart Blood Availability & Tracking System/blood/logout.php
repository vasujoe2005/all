<?php
include 'includes/session.php';

// Destroy the session
session_destroy();

// Redirect to login page
header('Location: index.php');
exit();
?>
