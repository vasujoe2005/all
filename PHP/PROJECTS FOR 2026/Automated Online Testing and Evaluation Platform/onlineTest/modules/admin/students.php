<?php
require_once '../../config/db.php';
require_once 'layout/header.php';

// Fetch all students
$stmt = $pdo->query("SELECT * FROM users WHERE role = 'student' ORDER BY created_at DESC");
$students = $stmt->fetchAll();
?>

<div class="container" style="max-width: 100%; padding: 0;">
    <h1>Student Management</h1>

    <div class="glass-panel">
        <h3 style="margin-bottom: 1.5rem;">Registered Students</h3>
        <table style="width: 100%; text-align: left; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border);">
                    <th style="padding: 1rem;">ID</th>
                    <th style="padding: 1rem;">Name</th>
                    <th style="padding: 1rem;">Email</th>
                    <th style="padding: 1rem;">Joined Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($students as $student): ?>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <td style="padding: 1rem; color: var(--text-muted);">#<?php echo $student['id']; ?></td>
                    <td style="padding: 1rem; font-weight: 500;"><?php echo htmlspecialchars($student['name']); ?></td>
                    <td style="padding: 1rem;"><?php echo htmlspecialchars($student['email']); ?></td>
                    <td style="padding: 1rem; color: var(--text-muted);"><?php echo date('M d, Y', strtotime($student['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
