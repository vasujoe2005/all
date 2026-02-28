<?php
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'student') {
    header("Location: /2025/cbt/index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | CBT Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/2025/cbt/assets/css/style.css">
    <style>
        .student-nav {
            background: rgba(255,255,255,0.05);
            padding: 1rem 0;
            border-bottom: 1px solid var(--border);
            margin-bottom: 2rem;
        }
        .nav-content {
            display: flex; 
            justify-content: space-between; 
            align-items: center;
        }
    </style>
</head>
<body>
    <nav class="student-nav">
        <div class="container nav-content">
            <span style="font-weight: 700; font-size: 1.25rem;">Automated Online Testing and Evaluation Platform</span>
            <div>
                <span style="margin-right: 1rem; color: var(--text-muted);">Hello, <?php echo $_SESSION['user_name']; ?></span>
                <a href="/2025/cbt/logout.php" class="btn-outline" style="padding: 0.5rem 1rem;">Logout</a>
            </div>
        </div>
    </nav>
