<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../index.php");
    exit();
}
require_once '../config.php';
require_once '../database.php';

// Fetch stats
$dept_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM departments"))['c'];
$staff_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM staffs"))['c'];
$subject_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM subjects"))['c'];
$alloc_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM timetable"))['c'];

include '../includes/header.php';
?>

<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="main-content w-100">
        <div class="container-fluid">
            <div class="page-header d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold fs-2">Dashboard</h2>
                    <p class="text-muted">Welcome back, Admin</p>
                </div>
                <div class="glass-card px-4 py-2">
                    <span class="text-muted small">Academic Year</span>
                    <div class="fw-bold">2025-2026</div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-4 mb-5">
                <div class="col-md-3">
                    <div class="glass-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="bg-secondary bg-opacity-10 p-3 rounded-3 text-dark">
                                <i class="fas fa-building fa-lg"></i>
                            </div>
                            <span class="badge bg-secondary bg-opacity-10 text-dark">+Active</span>
                        </div>
                        <h3 class="fw-bold mb-1"><?php echo $dept_count; ?></h3>
                        <span class="text-muted small">Departments</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="glass-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="bg-secondary bg-opacity-10 p-3 rounded-3 text-dark">
                                <i class="fas fa-chalkboard-teacher fa-lg"></i>
                            </div>
                            <span class="badge bg-secondary bg-opacity-10 text-dark">Staff</span>
                        </div>
                        <h3 class="fw-bold mb-1"><?php echo $staff_count; ?></h3>
                        <span class="text-muted small">Total Faculty</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="glass-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="bg-secondary bg-opacity-10 p-3 rounded-3 text-dark">
                                <i class="fas fa-book fa-lg"></i>
                            </div>
                            <span class="badge bg-secondary bg-opacity-10 text-dark">Subs</span>
                        </div>
                        <h3 class="fw-bold mb-1"><?php echo $subject_count; ?></h3>
                        <span class="text-muted small">Subjects</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="glass-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="bg-secondary bg-opacity-10 p-3 rounded-3 text-dark">
                                <i class="fas fa-list fa-lg"></i>
                            </div>
                            <span class="badge bg-secondary bg-opacity-10 text-dark">Slots</span>
                        </div>
                        <h3 class="fw-bold mb-1"><?php echo $alloc_count; ?></h3>
                        <span class="text-muted small">Allocated Slots</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
