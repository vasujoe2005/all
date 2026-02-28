<?php
$role = isset($_GET['role']) ? $_GET['role'] : 'student';
$role_title = ucfirst($role);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $role_title; ?> Login - Student–Faculty Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="hero" style="min-height: 100vh;">
        <div class="glass-panel auth-container" style="width: 100%; max-width: 480px; padding: 3rem;">
            
            <div style="margin-bottom: 2rem; position: relative;">
                <a href="index.php" style="color: var(--text-muted); position: absolute; left: 0; top: 50%; transform: translateY(-50%); font-size: 1.2rem; padding: 0.5rem; border-radius: 50%; hover:background:rgba(255,255,255,0.1);"><i class="fas fa-arrow-left"></i></a>
                <h2 style="color: var(--primary); text-align: center; margin: 0;"><?php echo $role_title; ?> Portal</h2>
            </div>

            <div class="auth-tabs" style="display: flex; background: rgba(0,0,0,0.2); padding: 0.5rem; border-radius: 0.75rem; margin-bottom: 2rem;">
                <button onclick="showForm('login')" id="tab-login" class="btn btn-primary" style="flex: 1; border-radius: 0.5rem;">Login</button>
                <button onclick="showForm('register')" id="tab-register" class="btn btn-secondary" style="flex: 1; border-radius: 0.5rem; border: none;">Register</button>
            </div>

            <!-- Login Form -->
            <form id="login-form" action="auth_action.php" method="POST">
                <input type="hidden" name="action" value="login">
                <input type="hidden" name="role" value="<?php echo $role; ?>">
                
                <div class="form-group">
                    <label>Email Address</label>
                    <div class="input-group">
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-group">
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Sign In</button>
            </form>

            <!-- Register Form -->
            <form id="register-form" action="auth_action.php" method="POST" style="display: none;">
                <input type="hidden" name="action" value="register">
                <input type="hidden" name="role" value="<?php echo $role; ?>">
                
                <div class="form-group">
                    <label>Full Name</label>
                    <div class="input-group">
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Email Address</label>
                    <div class="input-group">
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-group">
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <div class="input-group">
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Create Account</button>
            </form>

            <?php if(isset($_GET['error'])): ?>
                <div style="margin-top: 1.5rem; color: #fca5a5; text-align: center; background: rgba(239, 68, 68, 0.1); padding: 0.75rem; border-radius: 0.5rem; border: 1px solid rgba(239, 68, 68, 0.2);">
                    <i class="fas fa-exclamation-circle" style="margin-right: 0.5rem;"></i> <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>
            <?php if(isset($_GET['success'])): ?>
                <div style="margin-top: 1.5rem; color: #4ade80; text-align: center; background: rgba(34, 197, 94, 0.1); padding: 0.75rem; border-radius: 0.5rem; border: 1px solid rgba(34, 197, 94, 0.2);">
                    <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i> <?php echo htmlspecialchars($_GET['success']); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function showForm(type) {
            if (type === 'login') {
                document.getElementById('login-form').style.display = 'block';
                document.getElementById('register-form').style.display = 'none';
                document.getElementById('tab-login').classList.add('btn-primary');
                document.getElementById('tab-login').classList.remove('btn-secondary');
                document.getElementById('tab-register').classList.add('btn-secondary');
                document.getElementById('tab-register').classList.remove('btn-primary');
                // visual fix for buttons
                document.getElementById('tab-register').style.background = 'transparent';
                document.getElementById('tab-register').style.color = 'var(--text-muted)';
            } else {
                document.getElementById('login-form').style.display = 'none';
                document.getElementById('register-form').style.display = 'block';
                document.getElementById('tab-login').classList.add('btn-secondary');
                document.getElementById('tab-login').classList.remove('btn-primary');
                document.getElementById('tab-register').classList.add('btn-primary');
                document.getElementById('tab-register').classList.remove('btn-secondary');
                // visual fix
                document.getElementById('tab-login').style.background = 'transparent';
                document.getElementById('tab-login').style.color = 'var(--text-muted)';
                document.getElementById('tab-register').style.background = ''; // Reset to class style
                document.getElementById('tab-register').style.color = 'white';
            }
        }
    </script>
</body>
</html>
