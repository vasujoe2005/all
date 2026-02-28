<?php
session_start();
require_once '../config.php';
require_once '../database.php';

$msg = "";
$msg_type = "";

if (isset($_POST['add_entry'])) {
    $dept_id = $_POST['dept_id'];
    $sem_id = $_POST['sem_id'];
    $day_id = $_POST['day_id'];
    $timeslot_id = $_POST['timeslot_id'];
    $subject_id = $_POST['subject_id'];
    $staff_id = $_POST['staff_id'];
    $classroom_id = $_POST['classroom_id'];
    $type = $_POST['type'];
    $batch_id = isset($_POST['batch_id']) && $type == 'Practical' ? $_POST['batch_id'] : 'NULL';

    // Conflict Checks Omitted for brevity (same as previous)
    // ... [Conflict check code remains same] ...
    
    // Quick Re-Implement Conflict Check
    $conflict = false; $conflict_msg = "";
    $check_staff = mysqli_query($conn, "SELECT * FROM timetable WHERE staff_id='$staff_id' AND day_id='$day_id' AND timeslot_id='$timeslot_id'");
    if (mysqli_num_rows($check_staff) > 0) { $conflict = true; $conflict_msg = "Staff is busy."; }
    $check_room = mysqli_query($conn, "SELECT * FROM timetable WHERE classroom_id='$classroom_id' AND day_id='$day_id' AND timeslot_id='$timeslot_id'");
    if (mysqli_num_rows($check_room) > 0) { $conflict = true; $conflict_msg = "Room is occupied."; }

    if ($type == 'Lecture') {
        $check_class = mysqli_query($conn, "SELECT * FROM timetable WHERE department_id='$dept_id' AND semester_id='$sem_id' AND day_id='$day_id' AND timeslot_id='$timeslot_id'");
        if (mysqli_num_rows($check_class) > 0) { $conflict = true; $conflict_msg = "Class already has a session."; }
    } else {
        $check_lec = mysqli_query($conn, "SELECT * FROM timetable WHERE department_id='$dept_id' AND semester_id='$sem_id' AND day_id='$day_id' AND timeslot_id='$timeslot_id' AND type='Lecture'");
        if (mysqli_num_rows($check_lec) > 0) { $conflict = true; $conflict_msg = "Class has a Lecture."; }
        if (!$conflict && $batch_id != 'NULL') {
            $check_batch = mysqli_query($conn, "SELECT * FROM timetable WHERE batch_id=$batch_id AND day_id='$day_id' AND timeslot_id='$timeslot_id'");
            if (mysqli_num_rows($check_batch) > 0) { $conflict = true; $conflict_msg = "Batch is busy."; }
        }
    }

    if ($conflict) {
        $msg = "Conflict: " . $conflict_msg;
        $msg_type = "danger";
    } else {
        $query = "INSERT INTO timetable (department_id, semester_id, day_id, timeslot_id, subject_id, staff_id, classroom_id, type, batch_id) 
                  VALUES ('$dept_id', '$sem_id', '$day_id', '$timeslot_id', '$subject_id', '$staff_id', '$classroom_id', '$type', $batch_id)";
        mysqli_query($conn, $query);
        $msg = "Entry Added"; $msg_type = "success";
    }
}

include '../includes/header.php';
?>
<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    <div class="main-content w-100">
        <div class="container-fluid">
            <h2 class="mb-4 fw-bold">Manual Timetable</h2>
            
            <?php if ($msg): ?>
                <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show" role="alert">
                    <?php echo $msg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="glass-card p-4">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Department</label>
                            <select name="dept_id" id="dept_id" class="form-control" required onchange="loadSubjects()">
                                <option value="">Select Department</option>
                                <?php
                                $res = mysqli_query($conn, "SELECT * FROM departments");
                                while ($row = mysqli_fetch_assoc($res)) echo "<option value='{$row['id']}'>{$row['name']}</option>";
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Semester</label>
                            <select name="sem_id" id="sem_id" class="form-control" required onchange="loadSubjects()">
                                <option value="">Select Semester</option>
                                <?php
                                $res = mysqli_query($conn, "SELECT * FROM semesters");
                                while ($row = mysqli_fetch_assoc($res)) echo "<option value='{$row['id']}'>{$row['name']}</option>";
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Day</label>
                            <select name="day_id" class="form-control" required>
                                <option value="">Select Day</option>
                                <?php
                                // Ensure strict order
                                $res = mysqli_query($conn, "SELECT * FROM days ORDER BY id ASC");
                                while ($row = mysqli_fetch_assoc($res)) echo "<option value='{$row['id']}'>{$row['name']}</option>";
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Time Slot</label>
                            <select name="timeslot_id" class="form-control" required>
                                <option value="">Select Time</option>
                                <?php
                                $res = mysqli_query($conn, "SELECT * FROM timeslots WHERE category='Lecture' ORDER BY start_time");
                                while ($row = mysqli_fetch_assoc($res)) echo "<option value='{$row['id']}'>{$row['time_range']}</option>";
                                ?>
                            </select>
                        </div>

                        <!-- Row 2 -->
                        <div class="col-md-3">
                            <label class="form-label">Subject</label>
                            <select name="subject_id" id="subject_id" class="form-control" required onchange="loadStaff()">
                                <option value="">Select Dept/Sem First</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Staff</label>
                            <select name="staff_id" id="staff_id" class="form-control" required>
                                <option value="">Select Subject First</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Room</label>
                            <select name="classroom_id" class="form-control" required>
                                <option value="">Select Room</option>
                                <?php
                                $res = mysqli_query($conn, "SELECT * FROM classrooms");
                                while ($row = mysqli_fetch_assoc($res)) echo "<option value='{$row['id']}'>{$row['name']} ({$row['type']})</option>";
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Type</label>
                            <select name="type" id="entry_type" class="form-control" required onchange="toggleBatch()">
                                <option value="Lecture">Lecture</option>
                                <option value="Practical">Practical</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3 d-none" id="batch_container">
                            <label class="form-label">Batch</label>
                            <select name="batch_id" id="batch_id" class="form-control">
                                <option value="">Select Batch</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4 text-end">
                        <button type="submit" name="add_entry" class="btn btn-primary px-5">Add to Timetable</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function loadSubjects() {
    var dept_id = $('#dept_id').val();
    var sem_id = $('#sem_id').val();
    if(dept_id && sem_id) {
        $.ajax({
            url: '<?php echo BASE_URL; ?>ajax.php',
            type: 'POST',
            data: {action: 'get_subjects', dept_id: dept_id, sem_id: sem_id},
            success: function(res) { $('#subject_id').html(res); }
        });
        $.ajax({
            url: '<?php echo BASE_URL; ?>ajax.php',
            type: 'POST',
            data: {action: 'get_batches', sem_id: sem_id},
            success: function(res) { $('#batch_id').html(res); }
        });
    }
}
function loadStaff() {
    var subject_id = $('#subject_id').val();
    if(subject_id) {
        $.ajax({
            url: '<?php echo BASE_URL; ?>ajax.php',
            type: 'POST',
            data: {action: 'get_staff_by_subject', subject_id: subject_id},
            success: function(res) { $('#staff_id').html(res); }
        });
    }
}
function toggleBatch() {
    var type = $('#entry_type').val();
    if(type === 'Practical') { $('#batch_container').removeClass('d-none'); } 
    else { $('#batch_container').addClass('d-none'); }
}
</script>
<?php include '../includes/footer.php'; ?>
