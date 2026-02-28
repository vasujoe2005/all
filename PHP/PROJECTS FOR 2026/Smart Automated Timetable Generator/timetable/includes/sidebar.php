<div class="sidebar">
    <div class="px-4 py-4 mb-2">
        <!-- Logo / Title Area -->
        <h5 class="fw-bold text-white text-wrap">
           Smart Automated<br>Timetable Generator
        </h5>
    </div>

    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/dashboard.php">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'departments.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/departments.php">
                <i class="fas fa-building"></i> Departments
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'semesters.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/semesters.php">
                <i class="fas fa-list-ol"></i> Semesters
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'batches.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/batches.php">
                <i class="fas fa-users"></i> Batches
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'rooms.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/rooms.php">
                <i class="fas fa-door-open"></i> Classrooms
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'staffs.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/staffs.php">
                <i class="fas fa-chalkboard-teacher"></i> Staff Mgmt
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'subjects.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/subjects.php">
                <i class="fas fa-book"></i> Subjects
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'allocations.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/allocations.php">
                <i class="fas fa-exchange-alt"></i> Allocation
            </a>
        </li>
        
        <div class="px-3 mt-4 mb-2">
            <small class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Timetables</small>
        </div>

        <li class="nav-item">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'timetable.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/timetable.php">
                <i class="fas fa-edit"></i> Manual Entry
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'auto_generate.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/auto_generate.php">
                <i class="fas fa-magic"></i> Auto Generate
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'view_timetable.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/view_timetable.php">
                <i class="fas fa-table"></i> View Timetable
            </a>
        </li>
        <li class="nav-item mt-4 mb-5">
            <a class="nav-link text-danger" href="<?php echo BASE_URL; ?>logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
        <!-- Extra padding for scroll -->
        <li class="nav-item py-5"></li>
    </ul>
</div>
