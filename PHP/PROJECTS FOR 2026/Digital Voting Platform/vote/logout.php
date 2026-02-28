<?php
session_start();
session_destroy();
header("Location: /2025/vote/index.php");
exit();
?>
