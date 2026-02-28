<?php
session_start();
require_once '../config.php';
require_once '../database.php';

$msg = "";
$msg_type = "";

if (isset($_POST['auto_generate'])) {
    $dept_id = $_POST['dept_id'];
    $sem_id = $_POST['sem_id'];
    $classroom_id = $_POST['classroom_id']; // Default classroom for this class

    // 1. Clear existing constraints logic (Conflict check inside loop)
    // 2. Clear existing entries for this Dept+Sem to avoid duplication/mess
    mysqli_query($conn, "DELETE FROM timetable WHERE department_id='$dept_id' AND semester_id='$sem_id'");

    // 3. Get Subjects and their Loads
    $subjects = [];
    $sub_res = mysqli_query($conn, "SELECT * FROM subjects WHERE department_id='$dept_id' AND semester_id='$sem_id'");
    while ($sub = mysqli_fetch_assoc($sub_res)) {
        // Find assigned staff for this subject
        $staff_res = mysqli_query($conn, "SELECT staff_id FROM subject_staff WHERE subject_id='{$sub['id']}' LIMIT 1");
        if (mysqli_num_rows($staff_res) > 0) {
            $staff = mysqli_fetch_assoc($staff_res);
            $sub['staff_id'] = $staff['staff_id'];
            $subjects[] = $sub;
        } else {
            // Needs staff allocation
            $msg .= "Subject {$sub['name']} has no staff assigned. Skipped.<br>";
        }
    }

    if (empty($subjects)) {
        $msg = "No subjects found with assigned staff.";
        $msg_type = "danger";
    } else {
        // 4. Get Days and Allocatable Slots
        $days = [];
        $d_res = mysqli_query($conn, "SELECT * FROM days");
        while ($r = mysqli_fetch_assoc($d_res)) $days[] = $r['id'];

        $slots = [];
        $s_res = mysqli_query($conn, "SELECT * FROM timeslots WHERE category='Lecture'");
        while ($r = mysqli_fetch_assoc($s_res)) $slots[] = $r['id'];

        // 5. Algorithm (Randomized Greedy)
        $allocations = 0;
        $max_retries = 100; // Protection against infinite loops
        
        foreach ($subjects as $sub) {
            $needed = $sub['lectures_per_week'];
            $placed = 0;
            $retries = 0;

            while ($placed < $needed && $retries < $max_retries) {
                // Pick random Day and Slot
                $d = $days[array_rand($days)];
                $s = $slots[array_rand($slots)];

                // CONFLICT CHECKS
                
                // A. Check if this Class (Dept+Sem) is free at this time
                $check1 = mysqli_query($conn, "SELECT * FROM timetable WHERE department_id='$dept_id' AND semester_id='$sem_id' AND day_id='$d' AND timeslot_id='$s'");
                if (mysqli_num_rows($check1) > 0) {
                    $retries++; continue; // Class busy
                }

                // B. Check if Staff is free
                $check2 = mysqli_query($conn, "SELECT * FROM timetable WHERE staff_id='{$sub['staff_id']}' AND day_id='$d' AND timeslot_id='$s'");
                if (mysqli_num_rows($check2) > 0) {
                    $retries++; continue; // Staff busy
                }

                // C. Check if Room is free (Using the selected default classroom)
                $check3 = mysqli_query($conn, "SELECT * FROM timetable WHERE classroom_id='$classroom_id' AND day_id='$d' AND timeslot_id='$s'");
                if (mysqli_num_rows($check3) > 0) {
                    $retries++; continue; // Room occupied
                }

                // Checks passed, Insert
                $sql = "INSERT INTO timetable (department_id, semester_id, day_id, timeslot_id, subject_id, staff_id, classroom_id, type) 
                        VALUES ('$dept_id', '$sem_id', '$d', '$s', '{$sub['id']}', '{$sub['staff_id']}', '$classroom_id', 'Lecture')";
                
                if (mysqli_query($conn, $sql)) {
                    $placed++;
                    $allocations++;
                }
            }
            if ($placed < $needed) {
                $msg_type = "warning";
                $msg .= "Could not fully schedule {$sub['name']} (Allocated $placed/$needed). Crowded schedule.<br>";
            }
        }

        if ($msg_type != "warning") {
            $msg = "Timetable Generated Successfully! Allocated $allocations sessions.";
            $msg_type = "success";
        }
    }
}

include '../includes/header.php';
?>
<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    <div class="main-content w-100">
        <div class="container-fluid">
            <h2 class="mb-4 fw-bold">Auto-Generate Timetable</h2>
            
            <?php if ($msg): ?>
                <div class="alert alert-<?php echo $msg_type ?: 'info'; ?> alert-dismissible fade show" role="alert">
                    <?php echo $msg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="glass-card p-4">
                <div class="alert alert-light border border-secondary text-dark shadow-sm">
                    <i class="fas fa-magic me-2 text-dark"></i> This tool will automatically fill empty slots for a class based on subject load.
                    Existing entries for the selected class will be <b>wiped</b> before generation.
                </div>

                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Department</label>
                            <select name="dept_id" class="form-control" required>
                                <option value="">Select Department</option>
                                <?php
                                $res = mysqli_query($conn, "SELECT * FROM departments");
                                while ($row = mysqli_fetch_assoc($res)) echo "<option value='{$row['id']}'>{$row['name']}</option>";
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Semester</label>
                            <select name="sem_id" class="form-control" required>
                                <option value="">Select Semester</option>
                                <?php
                                $res = mysqli_query($conn, "SELECT * FROM semesters");
                                while ($row = mysqli_fetch_assoc($res)) echo "<option value='{$row['id']}'>{$row['name']}</option>";
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Default Classroom</label>
                            <select name="classroom_id" class="form-control" required>
                                <option value="">Select Home Room</option>
                                <?php
                                $res = mysqli_query($conn, "SELECT * FROM classrooms WHERE type='Classroom'");
                                while ($row = mysqli_fetch_assoc($res)) echo "<option value='{$row['id']}'>{$row['name']}</option>";
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4 text-end">
                        <button type="submit" name="auto_generate" class="btn btn-warning px-5 fw-bold text-dark">
                            <i class="fas fa-bolt me-2"></i> Generate Smartly
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
