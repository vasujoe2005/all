<?php include 'includes/header.php'; ?>

<div class="container" style="min-height: 80vh; display: flex; flex-direction: column; justify-content: center; align-items: center;">
    <h1 class="mb-2 text-center" style="font-size: 2.5rem; color: var(--primary-color);">Welcome to NSS Tracker</h1>
    <p class="mb-2 text-center" style="font-size: 1.2rem; color: #666;">Please select your role to proceed</p>
    
    <div class="role-select-container">
        <!-- Admin Role -->
        <a href="auth/login.php?role=admin" class="role-card">
            <div class="role-icon">🛡️</div>
            <h3>Admin / Officer</h3>
            <p>Manage events and verify records</p>
        </a>
        
        <!-- Volunteer Role -->
        <a href="auth/login.php?role=volunteer" class="role-card">
            <div class="role-icon">🤝</div>
            <h3>Volunteer</h3>
            <p>Track activities and service hours</p>
        </a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
