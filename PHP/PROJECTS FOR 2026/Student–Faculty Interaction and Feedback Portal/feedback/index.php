<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student–Faculty Interaction Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div class="hero">
        <div style="width: 100%; max-width: 1000px; text-align: center;">
            <h1 style="font-size: 3rem; margin-bottom: 1rem; background: linear-gradient(to right, var(--primary), var(--secondary)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Student–Faculty Interaction & Feedback Portal</h1>
            <p style="font-size: 1.25rem; color: var(--text-muted); margin-bottom: 2rem;">Seamless communication, real-time queries, and constructive feedback.</p>
            
            <div class="role-selection" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 2rem; max-width: 800px; margin: 3rem auto;">
                <a href="login.php?role=student" class="role-card glass-panel">
                    <div class="role-icon"><i class="fas fa-user-graduate"></i></div>
                    <h2>Student</h2>
                    <p style="color: var(--text-muted); margin-top: 0.5rem;">Post queries, view responses, and submit feedback.</p>
                </a>
                
                <a href="login.php?role=faculty" class="role-card glass-panel">
                    <div class="role-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <h2>Faculty</h2>
                    <p style="color: var(--text-muted); margin-top: 0.5rem;">Respond to queries, review feedback, and manage courses.</p>
                </a>
            </div>
        </div>
    </div>

</body>
</html>
