<?php
require '../config/db.php';
require '../includes/functions.php';

if (!isAdmin()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Future settings can vary here
    setFlash("Settings updated.");
}

require '../includes/header.php';
?>

<div class="container" style="padding: 50px 0;">
    <div class="glass-card" style="max-width: 600px; margin: 0 auto; border-color: var(--accent-color);">
        <h2 style="text-align: center; margin-bottom: 30px; color: var(--accent-color);">System Settings</h2>
        
        <div style="background: rgba(255,255,255,0.05); padding: 20px; border-radius: 8px; margin-bottom: 30px; text-align: center;">
            <h4 style="margin-bottom: 10px;">Election Management</h4>
            <p style="color: var(--text-muted); margin-bottom: 15px;">
                Election schedules are now managed individually for each election to support multiple simultaneous elections.
            </p>
            <a href="elections.php" class="btn btn-primary">Go to Election Management</a>
        </div>

        <form action="" method="POST">
            <!-- Future Global Settings can go here -->
            
            <div style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 5px;">Current Server Time:</p>
                <strong id="server-clock"><?php echo date('Y-m-d H:i:s'); ?></strong>
                <span class="badge" style="font-size: 0.8rem; background: var(--primary-color); padding: 2px 6px; border-radius: 4px; margin-left: 10px;"><?php echo date('T'); ?></span>
            </div>
            
            <script>
                // Simple script to keep the clock ticking locally so it feels "real-time"
                setInterval(() => {
                    const now = new Date();
                    // Manually formatting to match PHP Y-m-d H:i:s roughly
                    // Note: This shows client time, which we assume matches system time in this local setup.
                    const dateStr = now.getFullYear() + "-" + 
                                    String(now.getMonth()+1).padStart(2, '0') + "-" + 
                                    String(now.getDate()).padStart(2, '0') + " " + 
                                    String(now.getHours()).padStart(2, '0') + ":" + 
                                    String(now.getMinutes()).padStart(2, '0') + ":" + 
                                    String(now.getSeconds()).padStart(2, '0');
                    document.getElementById('server-clock').innerText = dateStr;
                }, 1000);
            </script>

            <!-- <button type="submit" class="btn btn-primary" style="width: 100%;">Update Settings</button> -->
        </form>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
