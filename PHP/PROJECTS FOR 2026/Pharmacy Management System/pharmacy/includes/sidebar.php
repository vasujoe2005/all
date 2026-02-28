<?php
$current_page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'];
?>
<aside class="sidebar">
    <div class="sidebar-brand">
        <span style="font-size: 1.1rem; line-height: 1.3;">Pharmacy Management System</span>
    </div>
    
    <ul class="sidebar-nav">
        <?php if($role == 'admin'): ?>
            <li>
                <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                    <i class="ri-dashboard-line"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="inventory.php" class="<?php echo ($current_page == 'inventory.php') ? 'active' : ''; ?>">
                    <i class="ri-medicine-bottle-line"></i> Inventory
                </a>
            </li>
            <li>
                <a href="categories.php" class="<?php echo ($current_page == 'categories.php') ? 'active' : ''; ?>">
                    <i class="ri-list-check"></i> Categories
                </a>
            </li>
            <li>
                <a href="manage_users.php" class="<?php echo ($current_page == 'manage_users.php') ? 'active' : ''; ?>">
                    <i class="ri-user-settings-line"></i> Users
                </a>
            </li>
            <li>
                <a href="sales_report.php" class="<?php echo ($current_page == 'sales_report.php') ? 'active' : ''; ?>">
                    <i class="ri-file-chart-line"></i> Sales Reports
                </a>
            </li>
        <?php else: ?>
             <li>
                <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                    <i class="ri-dashboard-line"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="billing.php" class="<?php echo ($current_page == 'billing.php') ? 'active' : ''; ?>">
                    <i class="ri-shopping-cart-2-line"></i> Billing
                </a>
            </li>
            <li>
                <a href="inventory_view.php" class="<?php echo ($current_page == 'inventory_view.php') ? 'active' : ''; ?>">
                    <i class="ri-medicine-bottle-line"></i> View Inventory
                </a>
            </li>
        <?php endif; ?>
        
        <li style="margin-top: 2rem; border-top: 1px solid rgba(0,0,0,0.05); padding-top: 1rem;">
            <a href="../logout.php" style="color: var(--danger);">
                <i class="ri-logout-box-line"></i> Logout
            </a>
        </li>
    </ul>
</aside>
